<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models\ListUserDevicesResponseBody\devices;

use AlibabaCloud\Dara\Model;

class netInterfaceInfo extends Model
{
    /**
     * @var string
     */
    public $IP;

    /**
     * @var string
     */
    public $interfaceName;

    /**
     * @var bool
     */
    public $isPrimary;

    /**
     * @var string
     */
    public $mac;

    /**
     * @var string
     */
    public $model;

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
    public $type;
    protected $_name = [
        'IP' => 'IP',
        'interfaceName' => 'InterfaceName',
        'isPrimary' => 'IsPrimary',
        'mac' => 'Mac',
        'model' => 'Model',
        'name' => 'Name',
        'status' => 'Status',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->IP) {
            $res['IP'] = $this->IP;
        }

        if (null !== $this->interfaceName) {
            $res['InterfaceName'] = $this->interfaceName;
        }

        if (null !== $this->isPrimary) {
            $res['IsPrimary'] = $this->isPrimary;
        }

        if (null !== $this->mac) {
            $res['Mac'] = $this->mac;
        }

        if (null !== $this->model) {
            $res['Model'] = $this->model;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['IP'])) {
            $model->IP = $map['IP'];
        }

        if (isset($map['InterfaceName'])) {
            $model->interfaceName = $map['InterfaceName'];
        }

        if (isset($map['IsPrimary'])) {
            $model->isPrimary = $map['IsPrimary'];
        }

        if (isset($map['Mac'])) {
            $model->mac = $map['Mac'];
        }

        if (isset($map['Model'])) {
            $model->model = $map['Model'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
