<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => '必須接受 :attribute。',
    'active_url' => ':attribute 不是有效的網址。',
    'after' => ':attribute 必須晚於 :date。',
    'after_or_equal' => ':attribute 必須晚於或等於 :date。',
    'alpha' => ':attribute 只能包含英文字母。',
    'alpha_dash' => ':attribute 只能包含字母、數字、連字號及底線。',
    'alpha_num' => ':attribute 只能包含字母及數字。',
    'array' => ':attribute 必須為陣列。',
    'before' => ':attribute 必須早於 :date。',
    'before_or_equal' => ':attribute 必須早於或等於 :date。',
    'between' => [
        'numeric' => ':attribute 必須介乎 :min 至 :max 之間。',
        'file' => ':attribute 檔案大小必須介乎 :min 至 :max KB 之間。',
        'string' => ':attribute 長度必須介乎 :min 至 :max 個字元之間。',
        'array' => ':attribute 必須包含 :min 至 :max 個項目。',
    ],
    'boolean' => ':attribute 欄位必須為 true 或 false。',
    'confirmed' => ':attribute 確認欄位不相符。',
    'date' => ':attribute 不是有效的日期。',
    'date_equals' => ':attribute 必須等於 :date。',
    'date_format' => ':attribute 不符合格式 :format。',
    'different' => ':attribute 與 :other 必須不同。',
    'digits' => ':attribute 必須為 :digits 位數字。',
    'digits_between' => ':attribute 必須介乎 :min 至 :max 位數字之間。',
    'dimensions' => ':attribute 圖片尺寸無效。',
    'distinct' => ':attribute 欄位包含重複值。',
    'email' => ':attribute 必須為有效的電郵地址。',
    'ends_with' => ':attribute 必須以下列其中一項結尾：:values。',
    'exists' => '所選的 :attribute 無效。',
    'file' => ':attribute 必須為檔案。',
    'filled' => ':attribute 欄位必須有值。',
    'gt' => [
        'numeric' => ':attribute 必須大於 :value。',
        'file' => ':attribute 檔案大小必須大於 :value KB。',
        'string' => ':attribute 長度必須多於 :value 個字元。',
        'array' => ':attribute 必須包含多於 :value 個項目。',
    ],
    'gte' => [
        'numeric' => ':attribute 必須大於或等於 :value。',
        'file' => ':attribute 檔案大小必須大於或等於 :value KB。',
        'string' => ':attribute 長度必須不少於 :value 個字元。',
        'array' => ':attribute 必須包含 :value 個或以上項目。',
    ],
    'image' => ':attribute 必須為圖片。',
    'in' => '所選的 :attribute 無效。',
    'in_array' => ':attribute 欄位不存在於 :other 中。',
    'integer' => ':attribute 必須為整數。',
    'ip' => ':attribute 必須為有效的 IP 地址。',
    'ipv4' => ':attribute 必須為有效的 IPv4 地址。',
    'ipv6' => ':attribute 必須為有效的 IPv6 地址。',
    'json' => ':attribute 必須為有效的 JSON 字串。',
    'lt' => [
        'numeric' => ':attribute 必須小於 :value。',
        'file' => ':attribute 檔案大小必須小於 :value KB。',
        'string' => ':attribute 長度必須少於 :value 個字元。',
        'array' => ':attribute 必須包含少於 :value 個項目。',
    ],
    'lte' => [
        'numeric' => ':attribute 必須小於或等於 :value。',
        'file' => ':attribute 檔案大小必須小於或等於 :value KB。',
        'string' => ':attribute 長度必須不多於 :value 個字元。',
        'array' => ':attribute 不可包含多於 :value 個項目。',
    ],
    'max' => [
        'numeric' => ':attribute 不可大於 :max。',
        'file' => ':attribute 檔案大小不可大於 :max KB。',
        'string' => ':attribute 長度不可多於 :max 個字元。',
        'array' => ':attribute 不可包含多於 :max 個項目。',
    ],
    'mimes' => ':attribute 必須為以下類型的檔案：:values。',
    'mimetypes' => ':attribute 必須為以下類型的檔案：:values。',
    'min' => [
        'numeric' => ':attribute 不可小於 :min。',
        'file' => ':attribute 檔案大小不可小於 :min KB。',
        'string' => ':attribute 長度不可少於 :min 個字元。',
        'array' => ':attribute 必須包含至少 :min 個項目。',
    ],
    'multiple_of' => ':attribute 必須為 :value 的倍數。',
    'not_in' => '所選的 :attribute 無效。',
    'not_regex' => ':attribute 格式無效。',
    'numeric' => ':attribute 必須為數字。',
    'password' => '密碼不正確。',
    'present' => ':attribute 欄位必須存在。',
    'regex' => ':attribute 格式無效。',
    'required' => ':attribute 為必填欄位。',
    'required_if' => '當 :other 為 :value 時，:attribute 為必填欄位。',
    'required_unless' => '除非 :other 在 :values 中，否則 :attribute 為必填欄位。',
    'required_with' => '當 :values 存在時，:attribute 為必填欄位。',
    'required_with_all' => '當 :values 皆存在時，:attribute 為必填欄位。',
    'required_without' => '當 :values 不存在時，:attribute 為必填欄位。',
    'required_without_all' => '當 :values 皆不存在時，:attribute 為必填欄位。',
    'same' => ':attribute 與 :other 必須相同。',
    'size' => [
        'numeric' => ':attribute 必須為 :size。',
        'file' => ':attribute 檔案大小必須為 :size KB。',
        'string' => ':attribute 長度必須為 :size 個字元。',
        'array' => ':attribute 必須包含 :size 個項目。',
    ],
    'starts_with' => ':attribute 必須以下列其中一項開頭：:values。',
    'string' => ':attribute 必須為字串。',
    'timezone' => ':attribute 必須為有效的時區。',
    'unique' => ':attribute 已被使用。',
    'uploaded' => ':attribute 上載失敗。',
    'url' => ':attribute 格式無效。',
    'uuid' => ':attribute 必須為有效的 UUID。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
