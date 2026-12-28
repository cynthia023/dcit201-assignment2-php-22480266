<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
