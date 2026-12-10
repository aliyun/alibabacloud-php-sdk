<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesResponseBody\data\items\caseRef;

class items extends Model
{
    /**
     * @var caseRef
     */
    public $caseRef;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $featureId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $priority;

    /**
     * @var string
     */
    public $relationSource;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'caseRef' => 'CaseRef',
        'enabled' => 'Enabled',
        'featureId' => 'FeatureId',
        'name' => 'Name',
        'priority' => 'Priority',
        'relationSource' => 'RelationSource',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->caseRef) {
            $this->caseRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseRef) {
            $res['CaseRef'] = null !== $this->caseRef ? $this->caseRef->toArray($noStream) : $this->caseRef;
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->relationSource) {
            $res['RelationSource'] = $this->relationSource;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['CaseRef'])) {
            $model->caseRef = caseRef::fromMap($map['CaseRef']);
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['RelationSource'])) {
            $model->relationSource = $map['RelationSource'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
