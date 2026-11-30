<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BChat\V20261127\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenB2BChat\V20261127\Models\ManageAgentEntitlementsResponseBody\error;

class ManageAgentEntitlementsResponseBody extends Model
{
    /**
     * @var string
     */
    public $edition;

    /**
     * @var bool
     */
    public $effective;

    /**
     * @var error
     */
    public $error;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'edition' => 'edition',
        'effective' => 'effective',
        'error' => 'error',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->error) {
            $this->error->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->edition) {
            $res['edition'] = $this->edition;
        }

        if (null !== $this->effective) {
            $res['effective'] = $this->effective;
        }

        if (null !== $this->error) {
            $res['error'] = null !== $this->error ? $this->error->toArray($noStream) : $this->error;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['edition'])) {
            $model->edition = $map['edition'];
        }

        if (isset($map['effective'])) {
            $model->effective = $map['effective'];
        }

        if (isset($map['error'])) {
            $model->error = error::fromMap($map['error']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
