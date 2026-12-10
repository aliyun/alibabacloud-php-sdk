<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictQualityIssue extends Model
{
    /**
     * @var string
     */
    public $candidateRef;

    /**
     * @var string
     */
    public $fieldRef;

    /**
     * @var string
     */
    public $identifier;

    /**
     * @var string
     */
    public $issueCode;

    /**
     * @var string
     */
    public $issueKey;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $objectKey;

    /**
     * @var string
     */
    public $objectType;

    /**
     * @var string
     */
    public $observedAt;

    /**
     * @var string
     */
    public $originKind;

    /**
     * @var string
     */
    public $source;
    protected $_name = [
        'candidateRef' => 'candidateRef',
        'fieldRef' => 'fieldRef',
        'identifier' => 'identifier',
        'issueCode' => 'issueCode',
        'issueKey' => 'issueKey',
        'message' => 'message',
        'name' => 'name',
        'objectKey' => 'objectKey',
        'objectType' => 'objectType',
        'observedAt' => 'observedAt',
        'originKind' => 'originKind',
        'source' => 'source',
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

        if (null !== $this->fieldRef) {
            $res['fieldRef'] = $this->fieldRef;
        }

        if (null !== $this->identifier) {
            $res['identifier'] = $this->identifier;
        }

        if (null !== $this->issueCode) {
            $res['issueCode'] = $this->issueCode;
        }

        if (null !== $this->issueKey) {
            $res['issueKey'] = $this->issueKey;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->objectKey) {
            $res['objectKey'] = $this->objectKey;
        }

        if (null !== $this->objectType) {
            $res['objectType'] = $this->objectType;
        }

        if (null !== $this->observedAt) {
            $res['observedAt'] = $this->observedAt;
        }

        if (null !== $this->originKind) {
            $res['originKind'] = $this->originKind;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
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

        if (isset($map['fieldRef'])) {
            $model->fieldRef = $map['fieldRef'];
        }

        if (isset($map['identifier'])) {
            $model->identifier = $map['identifier'];
        }

        if (isset($map['issueCode'])) {
            $model->issueCode = $map['issueCode'];
        }

        if (isset($map['issueKey'])) {
            $model->issueKey = $map['issueKey'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['objectKey'])) {
            $model->objectKey = $map['objectKey'];
        }

        if (isset($map['objectType'])) {
            $model->objectType = $map['objectType'];
        }

        if (isset($map['observedAt'])) {
            $model->observedAt = $map['observedAt'];
        }

        if (isset($map['originKind'])) {
            $model->originKind = $map['originKind'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        return $model;
    }
}
