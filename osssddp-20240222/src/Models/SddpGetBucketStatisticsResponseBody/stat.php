<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody\stat\modelTagStat;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody\stat\sensitiveIdentifyStat;

class stat extends Model
{
    /**
     * @var modelTagStat[]
     */
    public $modelTagStat;

    /**
     * @var sensitiveIdentifyStat
     */
    public $sensitiveIdentifyStat;
    protected $_name = [
        'modelTagStat' => 'ModelTagStat',
        'sensitiveIdentifyStat' => 'SensitiveIdentifyStat',
    ];

    public function validate()
    {
        if (\is_array($this->modelTagStat)) {
            Model::validateArray($this->modelTagStat);
        }
        if (null !== $this->sensitiveIdentifyStat) {
            $this->sensitiveIdentifyStat->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modelTagStat) {
            if (\is_array($this->modelTagStat)) {
                $res['ModelTagStat'] = [];
                $n1 = 0;
                foreach ($this->modelTagStat as $item1) {
                    $res['ModelTagStat'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sensitiveIdentifyStat) {
            $res['SensitiveIdentifyStat'] = null !== $this->sensitiveIdentifyStat ? $this->sensitiveIdentifyStat->toArray($noStream) : $this->sensitiveIdentifyStat;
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
        if (isset($map['ModelTagStat'])) {
            if (!empty($map['ModelTagStat'])) {
                $model->modelTagStat = [];
                $n1 = 0;
                foreach ($map['ModelTagStat'] as $item1) {
                    $model->modelTagStat[$n1] = modelTagStat::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SensitiveIdentifyStat'])) {
            $model->sensitiveIdentifyStat = sensitiveIdentifyStat::fromMap($map['SensitiveIdentifyStat']);
        }

        return $model;
    }
}
