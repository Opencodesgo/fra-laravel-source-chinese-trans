<?php
/**
 * Egulias，EmailValidator，警告，IPV6 ColonEnd
 */

namespace Egulias\EmailValidator\Warning;

class IPV6ColonEnd extends Warning
{
    public const CODE = 77;

    public function __construct()
    {
        $this->message = ':: found at the end of the domain literal';
        $this->rfcNumber = 5322;
    }
}
