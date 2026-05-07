<?php

use Illuminate\Support\Facades\File;
use Symfony\Component\Yaml\Yaml;

it('kafka entry exists in service templates', function () {
    $templates = get_service_templates();

    expect($templates->has('kafka'))->toBeTrue();
});

it('kafka template has all required fields', function () {
    $kafka = get_service_templates()->get('kafka');

    expect($kafka->documentation)->not->toBeEmpty()
        ->and($kafka->slogan)->not->toBeEmpty()
        ->and($kafka->compose)->not->toBeEmpty()
        ->and($kafka->logo)->not->toBeEmpty()
        ->and($kafka->tags)->not->toBeEmpty()
        ->and($kafka->category)->not->toBeEmpty();
});

it('kafka template declares port 9092', function () {
    $kafka = get_service_templates()->get('kafka');

    expect($kafka->port)->toBe('9092');
});

it('kafka compose decodes to valid yaml with a kafka service', function () {
    $kafka = get_service_templates()->get('kafka');
    $compose = Yaml::parse(base64_decode($kafka->compose));

    expect($compose)->toHaveKey('services')
        ->and($compose['services'])->toHaveKey('kafka');
});

it('kafka compose uses the confluentinc cp-kafka image', function () {
    $kafka = get_service_templates()->get('kafka');
    $compose = Yaml::parse(base64_decode($kafka->compose));

    expect($compose['services']['kafka']['image'])->toStartWith('confluentinc/cp-kafka:');
});

it('kafka compose is configured for single-node operation', function () {
    $kafka = get_service_templates()->get('kafka');
    $compose = Yaml::parse(base64_decode($kafka->compose));
    $env = implode("\n", $compose['services']['kafka']['environment']);

    expect($env)->toContain('KAFKA_OFFSETS_TOPIC_REPLICATION_FACTOR=1')
        ->and($env)->toContain('KAFKA_TRANSACTION_STATE_LOG_REPLICATION_FACTOR=1')
        ->and($env)->toContain('KAFKA_TRANSACTION_STATE_LOG_MIN_ISR=1');
});

it('kafka svg logo file exists', function () {
    expect(File::exists(public_path('svgs/kafka.svg')))->toBeTrue();
});
