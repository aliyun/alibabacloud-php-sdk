<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features\targetScope;

class features extends Model
{
    /**
     * @var string
     */
    public $featureId;

    /**
     * @var string
     */
    public $moduleId;

    /**
     * @var string
     */
    public $moduleName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var targetScope
     */
    public $targetScope;
    protected $_name = [
        'featureId' => 'FeatureId',
        'moduleId' => 'ModuleId',
        'moduleName' => 'ModuleName',
        'name' => 'Name',
        'revision' => 'Revision',
        'targetScope' => 'TargetScope',
    ];

    public function validate()
    {
        if (null !== $this->targetScope) {
            $this->targetScope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->moduleId) {
            $res['ModuleId'] = $this->moduleId;
        }

        if (null !== $this->moduleName) {
            $res['ModuleName'] = $this->moduleName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->targetScope) {
            $res['TargetScope'] = null !== $this->targetScope ? $this->targetScope->toArray($noStream) : $this->targetScope;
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
        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['ModuleId'])) {
            $model->moduleId = $map['ModuleId'];
        }

        if (isset($map['ModuleName'])) {
            $model->moduleName = $map['ModuleName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['TargetScope'])) {
            $model->targetScope = targetScope::fromMap($map['TargetScope']);
        }

        return $model;
    }
}
