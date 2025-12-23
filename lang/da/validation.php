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

    'accepted' => ':attribute skal accepteres.',
    'accepted_if' => ':attribute skal accepteres, når :other er :value.',
    'active_url' => ':attribute er ikke en gyldig URL.',
    'after' => ':attribute skal være en dato efter :date.',
    'after_or_equal' => ':attribute skal være en dato efter eller lig med :date.',
    'alpha' => ':attribute må kun indeholde bogstaver.',
    'alpha_dash' => ':attribute må kun indeholde bogstaver, tal, bindestreger og understregninger.',
    'alpha_num' => ':attribute må kun indeholde bogstaver og tal.',
    'array' => ':attribute skal være en array.',
    'ascii' => ':attribute må kun indeholde enkel-byte alfanumeriske tegn og symboler.',
    'before' => ':attribute skal være en dato før :date.',
    'before_or_equal' => ':attribute skal være en dato før eller lig med :date.',
    'between' => [
        'array' => ':attribute skal have mellem :min og :max elementer.',
        'file' => ':attribute skal være mellem :min og :max kilobytes.',
        'numeric' => ':attribute skal være mellem :min og :max.',
        'string' => ':attribute skal være mellem :min og :max tegn.',
    ],
    'boolean' => ':attribute skal være sandt eller falsk.',
    'can' => ':attribute indeholder en ikke-tilladt værdi.',
    'confirmed' => ':attribute bekræftelsen stemmer ikke overens.',
    'contains' => ':attribute mangler en påkrævet værdi.',
    'current_password' => 'Adgangskoden er forkert.',
    'date' => ':attribute er ikke en gyldig dato.',
    'date_equals' => ':attribute skal være en dato lig med :date.',
    'date_format' => ':attribute skal matche formatet :format.',
    'decimal' => ':attribute skal have :decimal decimaler.',
    'declined' => ':attribute skal afvises.',
    'declined_if' => ':attribute skal afvises, når :other er :value.',
    'different' => ':attribute og :other skal være forskellige.',
    'digits' => ':attribute skal være :digits cifre.',
    'digits_between' => ':attribute skal være mellem :min og :max cifre.',
    'dimensions' => ':attribute har ugyldige billeddimensioner.',
    'distinct' => ':attribute har en duplikeret værdi.',
    'doesnt_end_with' => ':attribute må ikke ende med en af følgende: :values.',
    'doesnt_start_with' => ':attribute må ikke starte med en af følgende: :values.',
    'email' => ':attribute skal være en gyldig e-mailadresse.',
    'ends_with' => ':attribute skal slutte med en af følgende: :values.',
    'enum' => 'Den valgte :attribute er ugyldig.',
    'exists' => 'Den valgte :attribute er ugyldig.',
    'extensions' => ':attribute skal have en af følgende udvidelser: :values.',
    'file' => ':attribute skal være en fil.',
    'filled' => ':attribute skal have en værdi.',
    'gt' => [
        'array' => ':attribute skal have mere end :value elementer.',
        'file' => ':attribute skal være større end :value kilobytes.',
        'numeric' => ':attribute skal være større end :value.',
        'string' => ':attribute skal være større end :value tegn.',
    ],
    'gte' => [
        'array' => ':attribute skal have :value elementer eller mere.',
        'file' => ':attribute skal være større end eller lig med :value kilobytes.',
        'numeric' => ':attribute skal være større end eller lig med :value.',
        'string' => ':attribute skal være større end eller lig med :value tegn.',
    ],
    'hex_color' => ':attribute skal være en gyldig hexadecimal farve.',
    'image' => ':attribute skal være et billede.',
    'in' => 'Den valgte :attribute er ugyldig.',
    'in_array' => ':attribute skal eksistere i :other.',
    'integer' => ':attribute skal være et heltal.',
    'ip' => ':attribute skal være en gyldig IP-adresse.',
    'ipv4' => ':attribute skal være en gyldig IPv4-adresse.',
    'ipv6' => ':attribute skal være en gyldig IPv6-adresse.',
    'json' => ':attribute skal være en gyldig JSON-streng.',
    'list' => ':attribute skal være en liste.',
    'lowercase' => ':attribute skal være små bogstaver.',
    'lt' => [
        'array' => ':attribute skal have mindre end :value elementer.',
        'file' => ':attribute skal være mindre end :value kilobytes.',
        'numeric' => ':attribute skal være mindre end :value.',
        'string' => ':attribute skal være mindre end :value tegn.',
    ],
    'lte' => [
        'array' => ':attribute må ikke have mere end :value elementer.',
        'file' => ':attribute skal være mindre end eller lig med :value kilobytes.',
        'numeric' => ':attribute skal være mindre end eller lig med :value.',
        'string' => ':attribute skal være mindre end eller lig med :value tegn.',
    ],
    'mac_address' => ':attribute skal være en gyldig MAC-adresse.',
    'max' => [
        'array' => ':attribute må ikke have mere end :max elementer.',
        'file' => ':attribute må ikke være større end :max kilobytes.',
        'numeric' => ':attribute må ikke være større end :max.',
        'string' => ':attribute må ikke være større end :max tegn.',
    ],
    'max_digits' => ':attribute må ikke have mere end :max cifre.',
    'mimes' => ':attribute skal være en fil af typen: :values.',
    'mimetypes' => ':attribute skal være en fil af typen: :values.',
    'min' => [
        'array' => ':attribute skal have mindst :min elementer.',
        'file' => ':attribute skal være mindst :min kilobytes.',
        'numeric' => ':attribute skal være mindst :min.',
        'string' => ':attribute skal være mindst :min tegn.',
    ],
    'min_digits' => ':attribute skal have mindst :min cifre.',
    'missing' => ':attribute skal mangle.',
    'missing_if' => ':attribute skal mangle, når :other er :value.',
    'missing_unless' => ':attribute skal mangle, medmindre :other er :value.',
    'missing_with' => ':attribute skal mangle, når :values er til stede.',
    'missing_with_all' => ':attribute skal mangle, når :values er til stede.',
    'multiple_of' => ':attribute skal være et multiplum af :value.',
    'not_in' => 'Den valgte :attribute er ugyldig.',
    'not_regex' => ':attribute formatet er ugyldigt.',
    'numeric' => ':attribute skal være et tal.',
    'password' => [
        'letters' => ':attribute skal indeholde mindst ét bogstav.',
        'mixed' => ':attribute skal indeholde mindst ét stort og ét lille bogstav.',
        'numbers' => ':attribute skal indeholde mindst ét tal.',
        'symbols' => ':attribute skal indeholde mindst ét symbol.',
        'uncompromised' => 'Den angivne :attribute er blevet fundet i en datalækage. Vælg venligst en anden :attribute.',
    ],
    'present' => ':attribute skal være til stede.',
    'present_if' => ':attribute skal være til stede, når :other er :value.',
    'present_unless' => ':attribute skal være til stede, medmindre :other er :value.',
    'present_with' => ':attribute skal være til stede, når :values er til stede.',
    'present_with_all' => ':attribute skal være til stede, når :values er til stede.',
    'prohibited' => ':attribute er forbudt.',
    'prohibited_if' => ':attribute er forbudt, når :other er :value.',
    'prohibited_unless' => ':attribute er forbudt, medmindre :other er i :values.',
    'prohibits' => ':attribute forbyder :other fra at være til stede.',
    'regex' => ':attribute formatet er ugyldigt.',
    'required' => ':attribute er påkrævet.',
    'required_array_keys' => ':attribute skal indeholde poster for: :values.',
    'required_if' => ':attribute er påkrævet, når :other er :value.',
    'required_if_accepted' => ':attribute er påkrævet, når :other er accepteret.',
    'required_if_declined' => ':attribute er påkrævet, når :other er afvist.',
    'required_unless' => ':attribute er påkrævet, medmindre :other er i :values.',
    'required_with' => ':attribute er påkrævet, når :values er til stede.',
    'required_with_all' => ':attribute er påkrævet, når :values er til stede.',
    'required_without' => ':attribute er påkræ',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute field must match :other.',
    'size' => [
        'array' => 'The :attribute field must contain :size items.',
        'file' => 'The :attribute field must be :size kilobytes.',
        'numeric' => 'The :attribute field must be :size.',
        'string' => 'The :attribute field must be :size characters.',
    ],
    'starts_with' => 'The :attribute field must start with one of the following: :values.',
    'string' => 'The :attribute field must be a string.',
    'timezone' => 'The :attribute field must be a valid timezone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'uppercase' => 'The :attribute field must be uppercase.',
    'url' => 'The :attribute field must be a valid URL.',
    'ulid' => 'The :attribute field must be a valid ULID.',
    'uuid' => 'The :attribute field must be a valid UUID.',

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
