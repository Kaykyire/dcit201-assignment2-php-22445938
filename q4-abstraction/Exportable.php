
<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
