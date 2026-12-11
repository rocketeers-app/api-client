<?php

use Rocketeers\Redactor;

/*
 * tests/Fixtures/vectors/redactor.json is shared with rocketeers-app/laravel-rust, which runs the same
 * cases against its port of this class. Regenerate it with packages/laravel-rust/tests/vectors/generate.php.
 */

dataset('redactor vectors', function () {
    $vectors = json_decode((string) file_get_contents(__DIR__.'/Fixtures/vectors/redactor.json'), true, 512, JSON_THROW_ON_ERROR);

    foreach ($vectors['cases'] as $index => $case) {
        yield $index.' '.$case['op'] => [$case];
    }
});

it('redacts exactly as the shared vectors say', function (array $case) {
    $redactor = new Redactor($case['extra_keys']);

    $actual = match ($case['op']) {
        'array' => $redactor->redactArray($case['input']),
        'request' => $redactor->redactRequestData($case['input']),
        'string' => $redactor->redactString($case['input']),
        'code' => $redactor->redactCode($case['input']),
        'code_snippet' => $redactor->redactCodeSnippet($case['input']),
        'trace' => $redactor->redactTrace($case['input']),
        'payload' => $redactor->redactPayload($case['input']),
    };

    if ($case['compare'] === 'json') {
        expect(json_decode($actual, true))->toBe(json_decode($case['expected'], true));
    } else {
        expect($actual)->toEqual($case['expected']);
    }
})->with('redactor vectors');
