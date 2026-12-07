<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerSQLJobDiagnosisResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $jobInsightId;
    protected $_name = [
        'jobInsightId' => 'jobInsightId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobInsightId) {
            $res['jobInsightId'] = $this->jobInsightId;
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
        if (isset($map['jobInsightId'])) {
            $model->jobInsightId = $map['jobInsightId'];
        }

        return $model;
    }
}
