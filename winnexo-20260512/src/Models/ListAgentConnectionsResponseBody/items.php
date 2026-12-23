<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAgentConnectionsResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var bool
     */
    public $available;

    /**
     * @var string
     */
    public $connectionCode;

    /**
     * @var string
     */
    public $connectionId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $unavailableReason;
    protected $_name = [
        'available' => 'available',
        'connectionCode' => 'connectionCode',
        'connectionId' => 'connectionId',
        'description' => 'description',
        'name' => 'name',
        'status' => 'status',
        'unavailableReason' => 'unavailableReason',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->available) {
            $res['available'] = $this->available;
        }

        if (null !== $this->connectionCode) {
            $res['connectionCode'] = $this->connectionCode;
        }

        if (null !== $this->connectionId) {
            $res['connectionId'] = $this->connectionId;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->unavailableReason) {
            $res['unavailableReason'] = $this->unavailableReason;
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
        if (isset($map['available'])) {
            $model->available = $map['available'];
        }

        if (isset($map['connectionCode'])) {
            $model->connectionCode = $map['connectionCode'];
        }

        if (isset($map['connectionId'])) {
            $model->connectionId = $map['connectionId'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['unavailableReason'])) {
            $model->unavailableReason = $map['unavailableReason'];
        }

        return $model;
    }
}
