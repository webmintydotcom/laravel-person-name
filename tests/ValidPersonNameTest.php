<?php

use Webminty\PersonName\Rules\ValidPersonName;

it('passes for a simple first name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'John', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a hyphenated last name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', 'Smith-Jones', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a name with an apostrophe', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', "O'Brien", function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a name with a space', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', 'De La Cruz', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a unicode name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'José', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('fails for a name that is too short', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'A', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for a name containing numbers', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'John3', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for a name with special characters', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'John@Doe', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for an empty string', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', '', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('respects custom min length', function () {
    $rule = new ValidPersonName(minLength: 3);
    $failed = false;

    $rule->validate('first_name', 'Jo', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('passes for a name with a period', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', 'St. John', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a name with multiple hyphens', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', 'Mary-Jane-Smith', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a CJK name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', '太郎', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a Cyrillic name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'Дмитрий', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for an Arabic name', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'محمد', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('passes for a name with a tilde', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('last_name', 'Muñoz', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

it('fails for a trailing hyphen', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 'John-', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for a trailing apostrophe', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', "John'", function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for only spaces', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', '   ', function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('fails for a non-string value', function () {
    $rule = new ValidPersonName;
    $failed = false;

    $rule->validate('first_name', 123, function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

