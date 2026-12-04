<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class UpdateQuotaRoutingRuleRequest extends Model
{
    /**
     * @var string
     */
    public $body;

    /**
     * @var string
     */
    public $pathType;

    /**
     * @var string
     */
    public $quotaPath;
    protected $_name = [
        'body' => 'body',
        'pathType' => 'pathType',
        'quotaPath' => 'quotaPath',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['body'] = $this->body;
        }

        if (null !== $this->pathType) {
            $res['pathType'] = $this->pathType;
        }

        if (null !== $this->quotaPath) {
            $res['quotaPath'] = $this->quotaPath;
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
        if (isset($map['body'])) {
            $model->body = $map['body'];
        }

        if (isset($map['pathType'])) {
            $model->pathType = $map['pathType'];
        }

        if (isset($map['quotaPath'])) {
            $model->quotaPath = $map['quotaPath'];
        }

        return $model;
    }
}
