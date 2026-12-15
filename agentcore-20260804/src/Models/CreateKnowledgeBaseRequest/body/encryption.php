<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateKnowledgeBaseRequest\body;

use AlibabaCloud\Dara\Model;

class encryption extends Model
{
    /**
     * @var string
     */
    public $kmsInstanceRef;

    /**
     * @var string
     */
    public $kmsKeyId;

    /**
     * @var string
     */
    public $mode;
    protected $_name = [
        'kmsInstanceRef' => 'kmsInstanceRef',
        'kmsKeyId' => 'kmsKeyId',
        'mode' => 'mode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->kmsInstanceRef) {
            $res['kmsInstanceRef'] = $this->kmsInstanceRef;
        }

        if (null !== $this->kmsKeyId) {
            $res['kmsKeyId'] = $this->kmsKeyId;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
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
        if (isset($map['kmsInstanceRef'])) {
            $model->kmsInstanceRef = $map['kmsInstanceRef'];
        }

        if (isset($map['kmsKeyId'])) {
            $model->kmsKeyId = $map['kmsKeyId'];
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        return $model;
    }
}
