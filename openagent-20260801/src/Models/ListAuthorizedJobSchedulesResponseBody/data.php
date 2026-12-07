<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListAuthorizedJobSchedulesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListAuthorizedJobSchedulesResponseBody\data\jobSchedules;

class data extends Model
{
    /**
     * @var jobSchedules[]
     */
    public $jobSchedules;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'jobSchedules' => 'jobSchedules',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
    ];

    public function validate()
    {
        if (\is_array($this->jobSchedules)) {
            Model::validateArray($this->jobSchedules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobSchedules) {
            if (\is_array($this->jobSchedules)) {
                $res['jobSchedules'] = [];
                $n1 = 0;
                foreach ($this->jobSchedules as $item1) {
                    $res['jobSchedules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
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
        if (isset($map['jobSchedules'])) {
            if (!empty($map['jobSchedules'])) {
                $model->jobSchedules = [];
                $n1 = 0;
                foreach ($map['jobSchedules'] as $item1) {
                    $model->jobSchedules[$n1] = jobSchedules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        return $model;
    }
}
