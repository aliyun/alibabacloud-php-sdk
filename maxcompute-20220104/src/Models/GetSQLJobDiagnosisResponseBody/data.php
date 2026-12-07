<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSQLJobDiagnosisResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSQLJobDiagnosisResponseBody\data\sceneResults;

class data extends Model
{
    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $jobInsightId;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var sceneResults[]
     */
    public $sceneResults;
    protected $_name = [
        'instanceId' => 'instanceId',
        'jobInsightId' => 'jobInsightId',
        'projectName' => 'projectName',
        'sceneResults' => 'sceneResults',
    ];

    public function validate()
    {
        if (\is_array($this->sceneResults)) {
            Model::validateArray($this->sceneResults);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->jobInsightId) {
            $res['jobInsightId'] = $this->jobInsightId;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->sceneResults) {
            if (\is_array($this->sceneResults)) {
                $res['sceneResults'] = [];
                $n1 = 0;
                foreach ($this->sceneResults as $item1) {
                    $res['sceneResults'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['jobInsightId'])) {
            $model->jobInsightId = $map['jobInsightId'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['sceneResults'])) {
            if (!empty($map['sceneResults'])) {
                $model->sceneResults = [];
                $n1 = 0;
                foreach ($map['sceneResults'] as $item1) {
                    $model->sceneResults[$n1] = sceneResults::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
