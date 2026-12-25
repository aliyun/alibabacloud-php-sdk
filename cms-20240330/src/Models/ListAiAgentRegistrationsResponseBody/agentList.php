<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAiAgentRegistrationsResponseBody;

use AlibabaCloud\Dara\Model;

class agentList extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $descriptionEn;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $nameEn;

    /**
     * @var int
     */
    public $rateLimitPerMin;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $uuid;
    protected $_name = [
        'description' => 'description',
        'descriptionEn' => 'descriptionEn',
        'name' => 'name',
        'nameEn' => 'nameEn',
        'rateLimitPerMin' => 'rateLimitPerMin',
        'source' => 'source',
        'status' => 'status',
        'uuid' => 'uuid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->descriptionEn) {
            $res['descriptionEn'] = $this->descriptionEn;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->nameEn) {
            $res['nameEn'] = $this->nameEn;
        }

        if (null !== $this->rateLimitPerMin) {
            $res['rateLimitPerMin'] = $this->rateLimitPerMin;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->uuid) {
            $res['uuid'] = $this->uuid;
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
        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['descriptionEn'])) {
            $model->descriptionEn = $map['descriptionEn'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['nameEn'])) {
            $model->nameEn = $map['nameEn'];
        }

        if (isset($map['rateLimitPerMin'])) {
            $model->rateLimitPerMin = $map['rateLimitPerMin'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['uuid'])) {
            $model->uuid = $map['uuid'];
        }

        return $model;
    }
}
