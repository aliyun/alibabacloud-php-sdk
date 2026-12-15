<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutCnameRequest\certificateConfiguration;

class PutCnameRequest extends Model
{
    /**
     * @var certificateConfiguration
     */
    public $certificateConfiguration;

    /**
     * @var string
     */
    public $domain;
    protected $_name = [
        'certificateConfiguration' => 'certificateConfiguration',
        'domain' => 'domain',
    ];

    public function validate()
    {
        if (null !== $this->certificateConfiguration) {
            $this->certificateConfiguration->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->certificateConfiguration) {
            $res['certificateConfiguration'] = null !== $this->certificateConfiguration ? $this->certificateConfiguration->toArray($noStream) : $this->certificateConfiguration;
        }

        if (null !== $this->domain) {
            $res['domain'] = $this->domain;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['certificateConfiguration'])) {
            $model->certificateConfiguration = certificateConfiguration::fromMap($map['certificateConfiguration']);
        }

        if (isset($map['domain'])) {
            $model->domain = $map['domain'];
        }

        return $model;
    }
}
