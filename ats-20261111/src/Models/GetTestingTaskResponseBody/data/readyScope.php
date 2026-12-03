<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody\data;

use AlibabaCloud\Dara\Model;

class readyScope extends Model
{
    /**
     * @var string
     */
    public $roundId;

    /**
     * @var string
     */
    public $scopeDigest;

    /**
     * @var int
     */
    public $scopeRevision;
    protected $_name = [
        'roundId' => 'RoundId',
        'scopeDigest' => 'ScopeDigest',
        'scopeRevision' => 'ScopeRevision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->roundId) {
            $res['RoundId'] = $this->roundId;
        }

        if (null !== $this->scopeDigest) {
            $res['ScopeDigest'] = $this->scopeDigest;
        }

        if (null !== $this->scopeRevision) {
            $res['ScopeRevision'] = $this->scopeRevision;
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
        if (isset($map['RoundId'])) {
            $model->roundId = $map['RoundId'];
        }

        if (isset($map['ScopeDigest'])) {
            $model->scopeDigest = $map['ScopeDigest'];
        }

        if (isset($map['ScopeRevision'])) {
            $model->scopeRevision = $map['ScopeRevision'];
        }

        return $model;
    }
}
