<?php

namespace App\Support;

use DateTimeImmutable;

final class PortfolioCsv
{
    private const HEADER = [
        'id',
        'date',
        'type',
        'asset',
        'amount',
        'costBasis',
        'bondCapital',
        'bondValue',
        'etfCapital',
        'etfValue',
        'currentValue',
        'note',
    ];

    public static function isValid(string $csv): bool
    {
        if (strlen($csv) > 2_000_000) {
            return false;
        }

        $csv = preg_replace('/\A(?:\xEF\xBB\xBF)+/', '', $csv);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $csv);
        rewind($stream);

        $header = fgetcsv($stream, null, ';', '"', '');
        if ($header !== self::HEADER) {
            fclose($stream);

            return false;
        }

        $records = [];
        $ids = [];
        while (($row = fgetcsv($stream, null, ';', '"', '')) !== false) {
            if ($row === [null]) {
                continue;
            }

            if (count($row) !== 12 || $row[0] === '') {
                fclose($stream);

                return false;
            }

            $idKey = 'id:'.$row[0];
            if (isset($ids[$idKey])) {
                fclose($stream);

                return false;
            }

            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $row[1]);
            if ($date === false || $date->format('Y-m-d') !== $row[1]) {
                fclose($stream);

                return false;
            }

            $noteLength = preg_match_all('/./us', $row[11]);
            if ($noteLength === false || $noteLength > 500) {
                fclose($stream);

                return false;
            }

            $ids[$idKey] = true;
            $records[] = [
                'date' => $row[1],
                'row' => $row,
                'order' => count($records),
            ];
        }
        fclose($stream);

        usort($records, static fn (array $a, array $b): int => [$a['date'], $a['order']] <=> [$b['date'], $b['order']]);

        $bond = 0.0;
        $etf = 0.0;
        foreach ($records as $index => $record) {
            $row = $record['row'];
            $number = static function (int $column) use ($row): ?float {
                if (! is_string($row[$column]) || trim($row[$column]) !== $row[$column] || ! is_numeric($row[$column])) {
                    return null;
                }

                $number = (float) $row[$column];

                return is_finite($number) && $number >= 0 ? $number : null;
            };

            if ($row[2] === 'opening' && $index === 0) {
                $bondCapital = $number(6);
                $bondValue = $number(7);
                $etfCapital = $number(8);
                $etfValue = $number(9);
                if ($bondCapital === null || $bondValue === null || $etfCapital === null || $etfValue === null) {
                    return false;
                }

                $bond = $bondCapital;
                $etf = $etfCapital;
            } elseif ($row[2] === 'snapshot') {
                if ($number(7) === null || $number(9) === null) {
                    return false;
                }
            } elseif (in_array($row[2], ['deposit', 'interest', 'sell'], true)) {
                if (! in_array($row[3], ['bond', 'etf'], true)) {
                    return false;
                }

                $amount = $number(4);
                if ($amount === null || $amount <= 0 || $number(10) === null) {
                    return false;
                }

                if ($row[3] === 'bond') {
                    if ($row[2] === 'deposit') {
                        $bond += $amount;
                    } elseif ($row[2] === 'sell') {
                        $costBasis = $number(5);
                        if ($costBasis === null) {
                            return false;
                        }
                        $bond -= $costBasis;
                    }
                    $bond = round($bond, 2);

                    if ($bond < 0 || ! is_finite($bond)) {
                        return false;
                    }
                } else {
                    if ($row[2] === 'deposit') {
                        $etf += $amount;
                    } elseif ($row[2] === 'sell') {
                        $costBasis = $number(5);
                        if ($costBasis === null) {
                            return false;
                        }
                        $etf -= $costBasis;
                    }
                    $etf = round($etf, 2);

                    if ($etf < 0 || ! is_finite($etf)) {
                        return false;
                    }
                }
            } else {
                return false;
            }
        }

        return true;
    }
}
