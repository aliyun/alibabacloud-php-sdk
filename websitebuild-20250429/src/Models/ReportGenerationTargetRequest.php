<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class ReportGenerationTargetRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $eventId;

    /**
     * @var string
     */
    public $generationTarget;

    /**
     * @var string
     */
    public $providerAppId;

    /**
     * @var string
     */
    public $providerTaskId;
    protected $_name = [
        'bizId' => 'BizId',
        'eventId' => 'EventId',
        'generationTarget' => 'GenerationTarget',
        'providerAppId' => 'ProviderAppId',
        'providerTaskId' => 'ProviderTaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->eventId) {
            $res['EventId'] = $this->eventId;
        }

        if (null !== $this->generationTarget) {
            $res['GenerationTarget'] = $this->generationTarget;
        }

        if (null !== $this->providerAppId) {
            $res['ProviderAppId'] = $this->providerAppId;
        }

        if (null !== $this->providerTaskId) {
            $res['ProviderTaskId'] = $this->providerTaskId;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['EventId'])) {
            $model->eventId = $map['EventId'];
        }

        if (isset($map['GenerationTarget'])) {
            $model->generationTarget = $map['GenerationTarget'];
        }

        if (isset($map['ProviderAppId'])) {
            $model->providerAppId = $map['ProviderAppId'];
        }

        if (isset($map['ProviderTaskId'])) {
            $model->providerTaskId = $map['ProviderTaskId'];
        }

        return $model;
    }
}
