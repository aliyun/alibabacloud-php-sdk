<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponseBody\data\classic;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponseBody\data\external;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponseBody\data\vpc;

class data extends Model
{
    /**
     * @var classic
     */
    public $classic;

    /**
     * @var external
     */
    public $external;

    /**
     * @var string
     */
    public $region;

    /**
     * @var vpc
     */
    public $vpc;
    protected $_name = [
        'classic' => 'classic',
        'external' => 'external',
        'region' => 'region',
        'vpc' => 'vpc',
    ];

    public function validate()
    {
        if (null !== $this->classic) {
            $this->classic->validate();
        }
        if (null !== $this->external) {
            $this->external->validate();
        }
        if (null !== $this->vpc) {
            $this->vpc->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->classic) {
            $res['classic'] = null !== $this->classic ? $this->classic->toArray($noStream) : $this->classic;
        }

        if (null !== $this->external) {
            $res['external'] = null !== $this->external ? $this->external->toArray($noStream) : $this->external;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->vpc) {
            $res['vpc'] = null !== $this->vpc ? $this->vpc->toArray($noStream) : $this->vpc;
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
        if (isset($map['classic'])) {
            $model->classic = classic::fromMap($map['classic']);
        }

        if (isset($map['external'])) {
            $model->external = external::fromMap($map['external']);
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['vpc'])) {
            $model->vpc = vpc::fromMap($map['vpc']);
        }

        return $model;
    }
}
