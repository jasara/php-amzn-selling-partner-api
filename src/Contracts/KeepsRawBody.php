<?php

namespace Jasara\AmznSPA\Contracts;

interface KeepsRawBody
{
    public function setRawBody(string $raw_body): void;
}
