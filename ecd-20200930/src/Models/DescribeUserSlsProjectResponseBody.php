<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class DescribeUserSlsProjectResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $projectName;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'projectName' => 'ProjectName',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->projectName)) {
            Model::validateArray($this->projectName);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->projectName) {
            if (\is_array($this->projectName)) {
                $res['ProjectName'] = [];
                $n1 = 0;
                foreach ($this->projectName as $item1) {
                    $res['ProjectName'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['ProjectName'])) {
            if (!empty($map['ProjectName'])) {
                $model->projectName = [];
                $n1 = 0;
                foreach ($map['ProjectName'] as $item1) {
                    $model->projectName[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
