<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasApplicationsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasApplicationsResponseBody\applications\applicationConfig;

class applications extends Model
{
    /**
     * @var applicationConfig
     */
    public $applicationConfig;

    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var string
     */
    public $applicationName;

    /**
     * @var string
     */
    public $applicationNote;

    /**
     * @var string
     */
    public $raspType;
    protected $_name = [
        'applicationConfig' => 'ApplicationConfig',
        'applicationId' => 'ApplicationId',
        'applicationName' => 'ApplicationName',
        'applicationNote' => 'ApplicationNote',
        'raspType' => 'RaspType',
    ];

    public function validate()
    {
        if (null !== $this->applicationConfig) {
            $this->applicationConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationConfig) {
            $res['ApplicationConfig'] = null !== $this->applicationConfig ? $this->applicationConfig->toArray($noStream) : $this->applicationConfig;
        }

        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->applicationName) {
            $res['ApplicationName'] = $this->applicationName;
        }

        if (null !== $this->applicationNote) {
            $res['ApplicationNote'] = $this->applicationNote;
        }

        if (null !== $this->raspType) {
            $res['RaspType'] = $this->raspType;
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
        if (isset($map['ApplicationConfig'])) {
            $model->applicationConfig = applicationConfig::fromMap($map['ApplicationConfig']);
        }

        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['ApplicationName'])) {
            $model->applicationName = $map['ApplicationName'];
        }

        if (isset($map['ApplicationNote'])) {
            $model->applicationNote = $map['ApplicationNote'];
        }

        if (isset($map['RaspType'])) {
            $model->raspType = $map['RaspType'];
        }

        return $model;
    }
}
