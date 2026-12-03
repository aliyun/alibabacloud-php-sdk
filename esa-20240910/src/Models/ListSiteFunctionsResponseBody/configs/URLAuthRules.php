<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models\ListSiteFunctionsResponseBody\configs;

use AlibabaCloud\Dara\Model;

class URLAuthRules extends Model
{
    /**
     * @var string
     */
    public $authType;

    /**
     * @var string
     */
    public $backupKey;

    /**
     * @var int
     */
    public $configId;

    /**
     * @var string
     */
    public $expirationTime;

    /**
     * @var string
     */
    public $mainKey;

    /**
     * @var string
     */
    public $rule;

    /**
     * @var string
     */
    public $ruleEnable;

    /**
     * @var string
     */
    public $ruleName;

    /**
     * @var string
     */
    public $sequence;

    /**
     * @var string
     */
    public $timestampFormat;

    /**
     * @var string
     */
    public $timestampName;

    /**
     * @var string
     */
    public $tokenName;
    protected $_name = [
        'authType' => 'AuthType',
        'backupKey' => 'BackupKey',
        'configId' => 'ConfigId',
        'expirationTime' => 'ExpirationTime',
        'mainKey' => 'MainKey',
        'rule' => 'Rule',
        'ruleEnable' => 'RuleEnable',
        'ruleName' => 'RuleName',
        'sequence' => 'Sequence',
        'timestampFormat' => 'TimestampFormat',
        'timestampName' => 'TimestampName',
        'tokenName' => 'TokenName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authType) {
            $res['AuthType'] = $this->authType;
        }

        if (null !== $this->backupKey) {
            $res['BackupKey'] = $this->backupKey;
        }

        if (null !== $this->configId) {
            $res['ConfigId'] = $this->configId;
        }

        if (null !== $this->expirationTime) {
            $res['ExpirationTime'] = $this->expirationTime;
        }

        if (null !== $this->mainKey) {
            $res['MainKey'] = $this->mainKey;
        }

        if (null !== $this->rule) {
            $res['Rule'] = $this->rule;
        }

        if (null !== $this->ruleEnable) {
            $res['RuleEnable'] = $this->ruleEnable;
        }

        if (null !== $this->ruleName) {
            $res['RuleName'] = $this->ruleName;
        }

        if (null !== $this->sequence) {
            $res['Sequence'] = $this->sequence;
        }

        if (null !== $this->timestampFormat) {
            $res['TimestampFormat'] = $this->timestampFormat;
        }

        if (null !== $this->timestampName) {
            $res['TimestampName'] = $this->timestampName;
        }

        if (null !== $this->tokenName) {
            $res['TokenName'] = $this->tokenName;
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
        if (isset($map['AuthType'])) {
            $model->authType = $map['AuthType'];
        }

        if (isset($map['BackupKey'])) {
            $model->backupKey = $map['BackupKey'];
        }

        if (isset($map['ConfigId'])) {
            $model->configId = $map['ConfigId'];
        }

        if (isset($map['ExpirationTime'])) {
            $model->expirationTime = $map['ExpirationTime'];
        }

        if (isset($map['MainKey'])) {
            $model->mainKey = $map['MainKey'];
        }

        if (isset($map['Rule'])) {
            $model->rule = $map['Rule'];
        }

        if (isset($map['RuleEnable'])) {
            $model->ruleEnable = $map['RuleEnable'];
        }

        if (isset($map['RuleName'])) {
            $model->ruleName = $map['RuleName'];
        }

        if (isset($map['Sequence'])) {
            $model->sequence = $map['Sequence'];
        }

        if (isset($map['TimestampFormat'])) {
            $model->timestampFormat = $map['TimestampFormat'];
        }

        if (isset($map['TimestampName'])) {
            $model->timestampName = $map['TimestampName'];
        }

        if (isset($map['TokenName'])) {
            $model->tokenName = $map['TokenName'];
        }

        return $model;
    }
}
