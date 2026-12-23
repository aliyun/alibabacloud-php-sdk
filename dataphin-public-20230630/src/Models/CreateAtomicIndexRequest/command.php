<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateAtomicIndexRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateAtomicIndexRequest\command\logics;

class command extends Model
{
    /**
     * @var int
     */
    public $bizEntityId;

    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var logics[]
     */
    public $logics;

    /**
     * @var string
     */
    public $metricDefinition;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'bizEntityId' => 'BizEntityId',
        'dataType' => 'DataType',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'logics' => 'Logics',
        'metricDefinition' => 'MetricDefinition',
        'name' => 'Name',
    ];

    public function validate()
    {
        if (\is_array($this->logics)) {
            Model::validateArray($this->logics);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizEntityId) {
            $res['BizEntityId'] = $this->bizEntityId;
        }

        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->logics) {
            if (\is_array($this->logics)) {
                $res['Logics'] = [];
                $n1 = 0;
                foreach ($this->logics as $item1) {
                    $res['Logics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->metricDefinition) {
            $res['MetricDefinition'] = $this->metricDefinition;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['BizEntityId'])) {
            $model->bizEntityId = $map['BizEntityId'];
        }

        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Logics'])) {
            if (!empty($map['Logics'])) {
                $model->logics = [];
                $n1 = 0;
                foreach ($map['Logics'] as $item1) {
                    $model->logics[$n1] = logics::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['MetricDefinition'])) {
            $model->metricDefinition = $map['MetricDefinition'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
