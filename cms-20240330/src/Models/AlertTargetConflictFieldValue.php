<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictFieldValue extends Model
{
    /**
     * @var string
     */
    public $candidateRef;

    /**
     * @var mixed
     */
    public $displayValue;

    /**
     * @var string
     */
    public $displayValueJson;

    /**
     * @var bool
     */
    public $masked;

    /**
     * @var bool
     */
    public $present;
    protected $_name = [
        'candidateRef' => 'candidateRef',
        'displayValue' => 'displayValue',
        'displayValueJson' => 'displayValueJson',
        'masked' => 'masked',
        'present' => 'present',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->candidateRef) {
            $res['candidateRef'] = $this->candidateRef;
        }

        if (null !== $this->displayValue) {
            $res['displayValue'] = $this->displayValue;
        }

        if (null !== $this->displayValueJson) {
            $res['displayValueJson'] = $this->displayValueJson;
        }

        if (null !== $this->masked) {
            $res['masked'] = $this->masked;
        }

        if (null !== $this->present) {
            $res['present'] = $this->present;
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
        if (isset($map['candidateRef'])) {
            $model->candidateRef = $map['candidateRef'];
        }

        if (isset($map['displayValue'])) {
            $model->displayValue = $map['displayValue'];
        }

        if (isset($map['displayValueJson'])) {
            $model->displayValueJson = $map['displayValueJson'];
        }

        if (isset($map['masked'])) {
            $model->masked = $map['masked'];
        }

        if (isset($map['present'])) {
            $model->present = $map['present'];
        }

        return $model;
    }
}
