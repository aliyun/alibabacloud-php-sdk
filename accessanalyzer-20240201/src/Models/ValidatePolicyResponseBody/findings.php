<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ValidatePolicyResponseBody;

use AlibabaCloud\Dara\Model;

class findings extends Model
{
    /**
     * @var string
     */
    public $findingType;

    /**
     * @var string
     */
    public $issueCode;

    /**
     * @var string[]
     */
    public $paths;
    protected $_name = [
        'findingType' => 'FindingType',
        'issueCode' => 'IssueCode',
        'paths' => 'Paths',
    ];

    public function validate()
    {
        if (\is_array($this->paths)) {
            Model::validateArray($this->paths);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->findingType) {
            $res['FindingType'] = $this->findingType;
        }

        if (null !== $this->issueCode) {
            $res['IssueCode'] = $this->issueCode;
        }

        if (null !== $this->paths) {
            if (\is_array($this->paths)) {
                $res['Paths'] = [];
                $n1 = 0;
                foreach ($this->paths as $item1) {
                    $res['Paths'][$n1] = $item1;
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
        if (isset($map['FindingType'])) {
            $model->findingType = $map['FindingType'];
        }

        if (isset($map['IssueCode'])) {
            $model->issueCode = $map['IssueCode'];
        }

        if (isset($map['Paths'])) {
            if (!empty($map['Paths'])) {
                $model->paths = [];
                $n1 = 0;
                foreach ($map['Paths'] as $item1) {
                    $model->paths[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
