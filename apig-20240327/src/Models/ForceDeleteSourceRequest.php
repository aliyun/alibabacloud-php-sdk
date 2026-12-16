<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class ForceDeleteSourceRequest extends Model
{
    /**
     * @var string
     */
    public $confirmationToken;

    /**
     * @var bool
     */
    public $dryRun;
    protected $_name = [
        'confirmationToken' => 'confirmationToken',
        'dryRun' => 'dryRun',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->confirmationToken) {
            $res['confirmationToken'] = $this->confirmationToken;
        }

        if (null !== $this->dryRun) {
            $res['dryRun'] = $this->dryRun;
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
        if (isset($map['confirmationToken'])) {
            $model->confirmationToken = $map['confirmationToken'];
        }

        if (isset($map['dryRun'])) {
            $model->dryRun = $map['dryRun'];
        }

        return $model;
    }
}
