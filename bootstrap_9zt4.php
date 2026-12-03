<?php
declare(strict_types=1);

final class Cfg_Theisle
{
    public const BUILD = 'ap4j-aacbc8';
    private const SCORES = ["core" => 8, "utils" => 4, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
