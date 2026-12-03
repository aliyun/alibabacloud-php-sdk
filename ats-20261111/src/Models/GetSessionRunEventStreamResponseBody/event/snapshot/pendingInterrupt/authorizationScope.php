<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt;

use AlibabaCloud\Dara\Model;

class authorizationScope extends Model
{
    /**
     * @var string[]
     */
    public $actions;

    /**
     * @var string
     */
    public $environment;

    /**
     * @var string[]
     */
    public $modificationAssets;

    /**
     * @var int
     */
    public $roundCount;

    /**
     * @var string
     */
    public $scopeTemplateDigest;

    /**
     * @var string
     */
    public $targetId;
    protected $_name = [
        'actions' => 'Actions',
        'environment' => 'Environment',
        'modificationAssets' => 'ModificationAssets',
        'roundCount' => 'RoundCount',
        'scopeTemplateDigest' => 'ScopeTemplateDigest',
        'targetId' => 'TargetId',
    ];

    public function validate()
    {
        if (\is_array($this->actions)) {
            Model::validateArray($this->actions);
        }
        if (\is_array($this->modificationAssets)) {
            Model::validateArray($this->modificationAssets);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actions) {
            if (\is_array($this->actions)) {
                $res['Actions'] = [];
                $n1 = 0;
                foreach ($this->actions as $item1) {
                    $res['Actions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->environment) {
            $res['Environment'] = $this->environment;
        }

        if (null !== $this->modificationAssets) {
            if (\is_array($this->modificationAssets)) {
                $res['ModificationAssets'] = [];
                $n1 = 0;
                foreach ($this->modificationAssets as $item1) {
                    $res['ModificationAssets'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->roundCount) {
            $res['RoundCount'] = $this->roundCount;
        }

        if (null !== $this->scopeTemplateDigest) {
            $res['ScopeTemplateDigest'] = $this->scopeTemplateDigest;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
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
        if (isset($map['Actions'])) {
            if (!empty($map['Actions'])) {
                $model->actions = [];
                $n1 = 0;
                foreach ($map['Actions'] as $item1) {
                    $model->actions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Environment'])) {
            $model->environment = $map['Environment'];
        }

        if (isset($map['ModificationAssets'])) {
            if (!empty($map['ModificationAssets'])) {
                $model->modificationAssets = [];
                $n1 = 0;
                foreach ($map['ModificationAssets'] as $item1) {
                    $model->modificationAssets[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RoundCount'])) {
            $model->roundCount = $map['RoundCount'];
        }

        if (isset($map['ScopeTemplateDigest'])) {
            $model->scopeTemplateDigest = $map['ScopeTemplateDigest'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        return $model;
    }
}
