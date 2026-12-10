<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictCurrentResult extends Model
{
    /**
     * @var int
     */
    public $conflictCount;

    /**
     * @var AlertTargetConflictCountsByType
     */
    public $countsByType;

    /**
     * @var string
     */
    public $dataBasis;

    /**
     * @var string
     */
    public $publishedAt;

    /**
     * @var int
     */
    public $qualityIssueCount;

    /**
     * @var string
     */
    public $readCompletedAt;

    /**
     * @var string
     */
    public $readStartedAt;

    /**
     * @var string
     */
    public $resultVersion;

    /**
     * @var string
     */
    public $ruleVersion;

    /**
     * @var AlertTargetConflictScope
     */
    public $scope;
    protected $_name = [
        'conflictCount' => 'conflictCount',
        'countsByType' => 'countsByType',
        'dataBasis' => 'dataBasis',
        'publishedAt' => 'publishedAt',
        'qualityIssueCount' => 'qualityIssueCount',
        'readCompletedAt' => 'readCompletedAt',
        'readStartedAt' => 'readStartedAt',
        'resultVersion' => 'resultVersion',
        'ruleVersion' => 'ruleVersion',
        'scope' => 'scope',
    ];

    public function validate()
    {
        if (null !== $this->countsByType) {
            $this->countsByType->validate();
        }
        if (null !== $this->scope) {
            $this->scope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflictCount) {
            $res['conflictCount'] = $this->conflictCount;
        }

        if (null !== $this->countsByType) {
            $res['countsByType'] = null !== $this->countsByType ? $this->countsByType->toArray($noStream) : $this->countsByType;
        }

        if (null !== $this->dataBasis) {
            $res['dataBasis'] = $this->dataBasis;
        }

        if (null !== $this->publishedAt) {
            $res['publishedAt'] = $this->publishedAt;
        }

        if (null !== $this->qualityIssueCount) {
            $res['qualityIssueCount'] = $this->qualityIssueCount;
        }

        if (null !== $this->readCompletedAt) {
            $res['readCompletedAt'] = $this->readCompletedAt;
        }

        if (null !== $this->readStartedAt) {
            $res['readStartedAt'] = $this->readStartedAt;
        }

        if (null !== $this->resultVersion) {
            $res['resultVersion'] = $this->resultVersion;
        }

        if (null !== $this->ruleVersion) {
            $res['ruleVersion'] = $this->ruleVersion;
        }

        if (null !== $this->scope) {
            $res['scope'] = null !== $this->scope ? $this->scope->toArray($noStream) : $this->scope;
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
        if (isset($map['conflictCount'])) {
            $model->conflictCount = $map['conflictCount'];
        }

        if (isset($map['countsByType'])) {
            $model->countsByType = AlertTargetConflictCountsByType::fromMap($map['countsByType']);
        }

        if (isset($map['dataBasis'])) {
            $model->dataBasis = $map['dataBasis'];
        }

        if (isset($map['publishedAt'])) {
            $model->publishedAt = $map['publishedAt'];
        }

        if (isset($map['qualityIssueCount'])) {
            $model->qualityIssueCount = $map['qualityIssueCount'];
        }

        if (isset($map['readCompletedAt'])) {
            $model->readCompletedAt = $map['readCompletedAt'];
        }

        if (isset($map['readStartedAt'])) {
            $model->readStartedAt = $map['readStartedAt'];
        }

        if (isset($map['resultVersion'])) {
            $model->resultVersion = $map['resultVersion'];
        }

        if (isset($map['ruleVersion'])) {
            $model->ruleVersion = $map['ruleVersion'];
        }

        if (isset($map['scope'])) {
            $model->scope = AlertTargetConflictScope::fromMap($map['scope']);
        }

        return $model;
    }
}
