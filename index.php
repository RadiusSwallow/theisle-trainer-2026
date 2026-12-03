<?php
declare(strict_types=1);

final class Cfg_Theisle
{
    public const BUILD = 'ap4j-aacbc8';
    private const SCORES = ["core" => 9, "utils" => 6, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
