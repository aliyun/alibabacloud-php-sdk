<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\GetMetricStoreResponseBody\encryptConf;

use AlibabaCloud\Dara\Model;

class userCmkInfo extends Model
{
    /**
     * @var string
     */
    public $arn;

    /**
     * @var string
     */
    public $cmkKeyId;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'arn' => 'arn',
        'cmkKeyId' => 'cmkKeyId',
        'regionId' => 'regionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->arn) {
            $res['arn'] = $this->arn;
        }

        if (null !== $this->cmkKeyId) {
            $res['cmkKeyId'] = $this->cmkKeyId;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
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
        if (isset($map['arn'])) {
            $model->arn = $map['arn'];
        }

        if (isset($map['cmkKeyId'])) {
            $model->cmkKeyId = $map['cmkKeyId'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        return $model;
    }
}
