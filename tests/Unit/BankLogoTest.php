<?php

use App\Support\BankLogo;

it('resolves bundled bank logos from common bank names', function () {
    expect(BankLogo::slug('Bank BNI'))->toBe('bni')
        ->and(BankLogo::slug('bca'))->toBe('bca')
        ->and(BankLogo::slug('Bank Mandiri'))->toBe('mandiri')
        ->and(BankLogo::slug('Bank Syariah Indonesia'))->toBe('bsi')
        ->and(BankLogo::slug('CIMB Niaga'))->toBe('cimb')
        ->and(BankLogo::slug('Tidak Dikenal'))->toBe('generic')
        ->and(BankLogo::slug(null))->toBe('generic');
});
