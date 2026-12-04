<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewJobInfoResponseBody\data;

use AlibabaCloud\Dara\Model;

class materializedViewJobInfoList extends Model
{
    /**
     * @var int
     */
    public $costCalculation;

    /**
     * @var float
     */
    public $costCu;

    /**
     * @var int
     */
    public $costTime;

    /**
     * @var string
     */
    public $extNodeId;

    /**
     * @var string
     */
    public $extProjectId;

    /**
     * @var string
     */
    public $extTaskId;

    /**
     * @var string
     */
    public $instId;

    /**
     * @var string
     */
    public $mvName;

    /**
     * @var string
     */
    public $mvProject;

    /**
     * @var string
     */
    public $mvSchema;

    /**
     * @var string
     */
    public $project;

    /**
     * @var int
     */
    public $savedCalculation;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var int
     */
    public $savedTime;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'costCalculation' => 'costCalculation',
        'costCu' => 'costCu',
        'costTime' => 'costTime',
        'extNodeId' => 'extNodeId',
        'extProjectId' => 'extProjectId',
        'extTaskId' => 'extTaskId',
        'instId' => 'instId',
        'mvName' => 'mvName',
        'mvProject' => 'mvProject',
        'mvSchema' => 'mvSchema',
        'project' => 'project',
        'savedCalculation' => 'savedCalculation',
        'savedCu' => 'savedCu',
        'savedTime' => 'savedTime',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->costCalculation) {
            $res['costCalculation'] = $this->costCalculation;
        }

        if (null !== $this->costCu) {
            $res['costCu'] = $this->costCu;
        }

        if (null !== $this->costTime) {
            $res['costTime'] = $this->costTime;
        }

        if (null !== $this->extNodeId) {
            $res['extNodeId'] = $this->extNodeId;
        }

        if (null !== $this->extProjectId) {
            $res['extProjectId'] = $this->extProjectId;
        }

        if (null !== $this->extTaskId) {
            $res['extTaskId'] = $this->extTaskId;
        }

        if (null !== $this->instId) {
            $res['instId'] = $this->instId;
        }

        if (null !== $this->mvName) {
            $res['mvName'] = $this->mvName;
        }

        if (null !== $this->mvProject) {
            $res['mvProject'] = $this->mvProject;
        }

        if (null !== $this->mvSchema) {
            $res['mvSchema'] = $this->mvSchema;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->savedCalculation) {
            $res['savedCalculation'] = $this->savedCalculation;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['costCalculation'])) {
            $model->costCalculation = $map['costCalculation'];
        }

        if (isset($map['costCu'])) {
            $model->costCu = $map['costCu'];
        }

        if (isset($map['costTime'])) {
            $model->costTime = $map['costTime'];
        }

        if (isset($map['extNodeId'])) {
            $model->extNodeId = $map['extNodeId'];
        }

        if (isset($map['extProjectId'])) {
            $model->extProjectId = $map['extProjectId'];
        }

        if (isset($map['extTaskId'])) {
            $model->extTaskId = $map['extTaskId'];
        }

        if (isset($map['instId'])) {
            $model->instId = $map['instId'];
        }

        if (isset($map['mvName'])) {
            $model->mvName = $map['mvName'];
        }

        if (isset($map['mvProject'])) {
            $model->mvProject = $map['mvProject'];
        }

        if (isset($map['mvSchema'])) {
            $model->mvSchema = $map['mvSchema'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['savedCalculation'])) {
            $model->savedCalculation = $map['savedCalculation'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
