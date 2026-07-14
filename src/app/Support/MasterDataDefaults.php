<?php

namespace App\Support;

final class MasterDataDefaults
{
    public const CATEGORIES = [
        'ファッション',
        '家電',
        'インテリア',
        'レディース',
        'メンズ',
        'コスメ',
        '本',
        'ゲーム',
        'スポーツ',
        'キッチン',
        'ハンドメイド',
        'アクセサリー',
        'おもちゃ',
        'ベビー・キッズ',
    ];

    public const CONDITIONS = [
        '良好',
        '目立った傷や汚れなし',
        'やや傷や汚れあり',
        '状態が悪い',
    ];

    private function __construct()
    {
    }
}