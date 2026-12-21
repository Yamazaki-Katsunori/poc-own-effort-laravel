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

    'accepted' => ':attributeを承認してください。',
    'accepted_if' => ':otherが:valueの場合、:attributeを承認してください。',
    'active_url' => ':attributeは有効なURLではありません。',
    'after' => ':attributeには:dateより後の日付を指定してください。',
    'after_or_equal' => ':attributeには:date以降の日付を指定してください。',
    'alpha' => ':attributeはアルファベットのみで指定してください。',
    'alpha_dash' => ':attributeは英数字、ハイフン、アンダースコアのみで指定してください。',
    'alpha_num' => ':attributeは英数字のみで指定してください。',
    'any_of' => ':attributeが無効です。',
    'array' => ':attributeは配列で指定してください。',
    'array_keys' => ':attributeには次のキーのみを含めることができます: :values。',
    'ascii' => ':attributeは半角英数字と記号のみで指定してください。',
    'base64' => ':attributeは有効なBase64文字列で指定してください。',
    'before' => ':attributeには:dateより前の日付を指定してください。',
    'before_or_equal' => ':attributeには:date以前の日付を指定してください。',
    'between' => [
        'array' => ':attributeの項目数は:min個から:max個の間で指定してください。',
        'file' => ':attributeのファイルサイズは:min KBから:max KBの間で指定してください。',
        'numeric' => ':attributeは:minから:maxの間で指定してください。',
        'string' => ':attributeは:min文字から:max文字の間で指定してください。',
    ],
    'boolean' => ':attributeはtrueかfalseを指定してください。',
    'can' => ':attributeに権限のない値が含まれています。',
    'confirmed' => ':attributeと確認用の値が一致しません。',
    'contains' => ':attributeに必要な値が含まれていません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attributeは有効な日付ではありません。',
    'date_equals' => ':attributeは:dateと同じ日付を指定してください。',
    'date_format' => ':attributeの形式は:formatと一致しません。',
    'decimal' => ':attributeは小数点以下:decimal桁で指定してください。',
    'declined' => ':attributeを拒否してください。',
    'declined_if' => ':otherが:valueの場合、:attributeを拒否してください。',
    'different' => ':attributeと:otherには異なる値を指定してください。',
    'digits' => ':attributeは:digits桁で指定してください。',
    'digits_between' => ':attributeは:min桁から:max桁の間で指定してください。',
    'dimensions' => ':attributeの画像サイズが無効です。',
    'distinct' => ':attributeの値が重複しています。',
    'doesnt_contain' => ':attributeには次のいずれも含めないでください: :values。',
    'doesnt_end_with' => ':attributeの末尾は次のいずれか以外にしてください: :values。',
    'doesnt_start_with' => ':attributeの先頭は次のいずれか以外にしてください: :values。',
    'email' => ':attributeは有効なメールアドレス形式で指定してください。',
    'encoding' => ':attributeは:encodingでエンコードされている必要があります。',
    'ends_with' => ':attributeの末尾は次のいずれかである必要があります: :values。',
    'enum' => '選択された:attributeは無効です。',
    'exists' => '選択された:attributeは無効です。',
    'extensions' => ':attributeには次のいずれかの拡張子を指定してください: :values。',
    'file' => ':attributeはファイルで指定してください。',
    'filled' => ':attributeに値を指定してください。',
    'gt' => [
        'array' => ':attributeの項目数は:value個より多く指定してください。',
        'file' => ':attributeのファイルサイズは:value KBより大きく指定してください。',
        'numeric' => ':attributeは:valueより大きく指定してください。',
        'string' => ':attributeは:value文字より多く指定してください。',
    ],
    'gte' => [
        'array' => ':attributeの項目数は:value個以上で指定してください。',
        'file' => ':attributeのファイルサイズは:value KB以上で指定してください。',
        'numeric' => ':attributeは:value以上で指定してください。',
        'string' => ':attributeは:value文字以上で指定してください。',
    ],
    'hex_color' => ':attributeは有効な16進数カラーコードで指定してください。',
    'image' => ':attributeは画像ファイルで指定してください。',
    'in' => '選択された:attributeは無効です。',
    'in_array' => ':attributeは:otherの中に存在しません。',
    'in_array_keys' => ':attributeには次のキーの少なくとも1つを含める必要があります: :values。',
    'integer' => ':attributeは整数で指定してください。',
    'ip' => ':attributeは有効なIPアドレスで指定してください。',
    'ipv4' => ':attributeは有効なIPv4アドレスで指定してください。',
    'ipv6' => ':attributeは有効なIPv6アドレスで指定してください。',
    'json' => ':attributeは有効なJSON文字列で指定してください。',
    'list' => ':attributeはリスト形式で指定してください。',
    'lowercase' => ':attributeは小文字で指定してください。',
    'lt' => [
        'array' => ':attributeの項目数は:value個より少なく指定してください。',
        'file' => ':attributeのファイルサイズは:value KBより小さく指定してください。',
        'numeric' => ':attributeは:valueより小さく指定してください。',
        'string' => ':attributeは:value文字より少なく指定してください。',
    ],
    'lte' => [
        'array' => ':attributeの項目数は:value個以下で指定してください。',
        'file' => ':attributeのファイルサイズは:value KB以下で指定してください。',
        'numeric' => ':attributeは:value以下で指定してください。',
        'string' => ':attributeは:value文字以下で指定してください。',
    ],
    'mac_address' => ':attributeは有効なMACアドレスで指定してください。',
    'max' => [
        'array' => ':attributeの項目数は:max個以下で指定してください。',
        'file' => ':attributeのファイルサイズは:max KB以下で指定してください。',
        'numeric' => ':attributeは:max以下で指定してください。',
        'string' => ':attributeは:max文字以下で指定してください。',
    ],
    'max_digits' => ':attributeは:max桁以下で指定してください。',
    'mimes' => ':attributeには次のタイプのファイルを指定してください: :values。',
    'mimetypes' => ':attributeには次のタイプのファイルを指定してください: :values。',
    'min' => [
        'array' => ':attributeの項目数は:min個以上で指定してください。',
        'file' => ':attributeのファイルサイズは:min KB以上で指定してください。',
        'numeric' => ':attributeは:min以上で指定してください。',
        'string' => ':attributeは:min文字以上で指定してください。',
    ],
    'min_digits' => ':attributeは:min桁以上で指定してください。',
    'missing' => ':attributeは存在してはいけません。',
    'missing_if' => ':otherが:valueの場合、:attributeは存在してはいけません。',
    'missing_unless' => ':otherが:valueでない限り、:attributeは存在してはいけません。',
    'missing_with' => ':valuesが指定されている場合、:attributeは存在してはいけません。',
    'missing_with_all' => ':valuesがすべて指定されている場合、:attributeは存在してはいけません。',
    'multiple_of' => ':attributeは:valueの倍数で指定してください。',
    'not_in' => '選択された:attributeは無効です。',
    'not_regex' => ':attributeの形式が無効です。',
    'numeric' => ':attributeは数値で指定してください。',
    'password' => [
        'letters' => ':attributeは少なくとも1つの英字を含める必要があります。',
        'mixed' => ':attributeは少なくとも1つの大文字と小文字を含める必要があります。',
        'numbers' => ':attributeは少なくとも1つの数字を含める必要があります。',
        'symbols' => ':attributeは少なくとも1つの記号を含める必要があります。',
        'uncompromised' => '指定された:attributeはデータ漏洩で検出されています。別の:attributeを指定してください。',
    ],
    'present' => ':attributeが存在している必要があります。',
    'present_if' => ':otherが:valueの場合、:attributeが存在している必要があります。',
    'present_unless' => ':otherが:valueでない限り、:attributeが存在している必要があります。',
    'present_with' => ':valuesが指定されている場合、:attributeが存在している必要があります。',
    'present_with_all' => ':valuesがすべて指定されている場合、:attributeが存在している必要があります。',
    'prohibited' => ':attributeの入力は禁止されています。',
    'prohibited_if' => ':otherが:valueの場合、:attributeの入力は禁止されています。',
    'prohibited_if_accepted' => ':otherが承認されている場合、:attributeの入力は禁止されています。',
    'prohibited_if_declined' => ':otherが拒否されている場合、:attributeの入力は禁止されています。',
    'prohibited_unless' => ':otherが:valuesでない限り、:attributeの入力は禁止されています。',
    'prohibits' => ':attributeが指定されている場合、:otherの入力は禁止されています。',
    'regex' => ':attributeの形式が無効です。',
    'required' => ':attributeは必須項目です。',
    'required_array_keys' => ':attributeには次の項目を含める必要があります: :values。',
    'required_if' => ':otherが:valueの場合、:attributeは必須項目です。',
    'required_if_accepted' => ':otherが承認されている場合、:attributeは必須項目です。',
    'required_if_declined' => ':otherが拒否されている場合、:attributeは必須項目です。',
    'required_unless' => ':otherが:valuesでない限り、:attributeは必須項目です。',
    'required_with' => ':valuesが指定されている場合、:attributeは必須項目です。',
    'required_with_all' => ':valuesがすべて指定されている場合、:attributeは必須項目です。',
    'required_without' => ':valuesが指定されていない場合、:attributeは必須項目です。',
    'required_without_all' => ':valuesがすべて指定されていない場合、:attributeは必須項目です。',
    'same' => ':attributeと:otherが一致しません。',
    'size' => [
        'array' => ':attributeの項目数は:size個で指定してください。',
        'file' => ':attributeのファイルサイズは:size KBで指定してください。',
        'numeric' => ':attributeは:sizeで指定してください。',
        'string' => ':attributeは:size文字で指定してください。',
    ],
    'starts_with' => ':attributeの先頭は次のいずれかである必要があります: :values。',
    'string' => ':attributeは文字列で指定してください。',
    'timezone' => ':attributeは有効なタイムゾーンで指定してください。',
    'unique' => ':attributeはすでに使用されています。',
    'uploaded' => ':attributeのアップロードに失敗しました。',
    'uppercase' => ':attributeは大文字で指定してください。',
    'url' => ':attributeは有効なURL形式で指定してください。',
    'ulid' => ':attributeは有効なULIDで指定してください。',
    'uuid' => ':attributeは有効なUUIDで指定してください。',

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

    'attributes' => [
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],

];
