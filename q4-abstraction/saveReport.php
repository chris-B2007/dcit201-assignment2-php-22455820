<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 4
declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $basename)) {
        throw new InvalidArgumentException('Basename may only contain letters, digits, _ and -');
    }
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
