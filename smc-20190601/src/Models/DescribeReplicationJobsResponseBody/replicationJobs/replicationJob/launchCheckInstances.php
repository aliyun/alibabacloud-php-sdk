<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Smc\V20190601\Models\DescribeReplicationJobsResponseBody\replicationJobs\replicationJob;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Smc\V20190601\Models\DescribeReplicationJobsResponseBody\replicationJobs\replicationJob\launchCheckInstances\launchCheckInstance;

class launchCheckInstances extends Model
{
    /**
     * @var launchCheckInstance[]
     */
    public $launchCheckInstance;
    protected $_name = [
        'launchCheckInstance' => 'LaunchCheckInstance',
    ];

    public function validate()
    {
        if (\is_array($this->launchCheckInstance)) {
            Model::validateArray($this->launchCheckInstance);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->launchCheckInstance) {
            if (\is_array($this->launchCheckInstance)) {
                $res['LaunchCheckInstance'] = [];
                $n1 = 0;
                foreach ($this->launchCheckInstance as $item1) {
                    $res['LaunchCheckInstance'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['LaunchCheckInstance'])) {
            if (!empty($map['LaunchCheckInstance'])) {
                $model->launchCheckInstance = [];
                $n1 = 0;
                foreach ($map['LaunchCheckInstance'] as $item1) {
                    $model->launchCheckInstance[$n1] = launchCheckInstance::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
