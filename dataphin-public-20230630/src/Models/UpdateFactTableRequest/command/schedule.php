<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\schedule\upstreamNodes;

class schedule extends Model
{
    /**
     * @var string
     */
    public $cronExpression;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var upstreamNodes[]
     */
    public $upstreamNodes;
    protected $_name = [
        'cronExpression' => 'CronExpression',
        'resourceGroupId' => 'ResourceGroupId',
        'upstreamNodes' => 'UpstreamNodes',
    ];

    public function validate()
    {
        if (\is_array($this->upstreamNodes)) {
            Model::validateArray($this->upstreamNodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cronExpression) {
            $res['CronExpression'] = $this->cronExpression;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->upstreamNodes) {
            if (\is_array($this->upstreamNodes)) {
                $res['UpstreamNodes'] = [];
                $n1 = 0;
                foreach ($this->upstreamNodes as $item1) {
                    $res['UpstreamNodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['CronExpression'])) {
            $model->cronExpression = $map['CronExpression'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['UpstreamNodes'])) {
            if (!empty($map['UpstreamNodes'])) {
                $model->upstreamNodes = [];
                $n1 = 0;
                foreach ($map['UpstreamNodes'] as $item1) {
                    $model->upstreamNodes[$n1] = upstreamNodes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
