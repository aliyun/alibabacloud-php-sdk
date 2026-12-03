<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models\ListOriginPoolsResponseBody\originPools;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ESA\V20240910\Models\ListOriginPoolsResponseBody\originPools\origins\authConf;
use AlibabaCloud\SDK\ESA\V20240910\Models\ListOriginPoolsResponseBody\originPools\origins\sourceInfo;

class origins extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var authConf
     */
    public $authConf;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var mixed
     */
    public $header;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $innerType;

    /**
     * @var string
     */
    public $ipVersionPolicy;

    /**
     * @var string
     */
    public $name;

    /**
     * @var sourceInfo
     */
    public $sourceInfo;

    /**
     * @var string
     */
    public $type;

    /**
     * @var int
     */
    public $weight;
    protected $_name = [
        'address' => 'Address',
        'authConf' => 'AuthConf',
        'enabled' => 'Enabled',
        'header' => 'Header',
        'id' => 'Id',
        'innerType' => 'InnerType',
        'ipVersionPolicy' => 'IpVersionPolicy',
        'name' => 'Name',
        'sourceInfo' => 'SourceInfo',
        'type' => 'Type',
        'weight' => 'Weight',
    ];

    public function validate()
    {
        if (null !== $this->authConf) {
            $this->authConf->validate();
        }
        if (null !== $this->sourceInfo) {
            $this->sourceInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['Address'] = $this->address;
        }

        if (null !== $this->authConf) {
            $res['AuthConf'] = null !== $this->authConf ? $this->authConf->toArray($noStream) : $this->authConf;
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->header) {
            $res['Header'] = $this->header;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->innerType) {
            $res['InnerType'] = $this->innerType;
        }

        if (null !== $this->ipVersionPolicy) {
            $res['IpVersionPolicy'] = $this->ipVersionPolicy;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->sourceInfo) {
            $res['SourceInfo'] = null !== $this->sourceInfo ? $this->sourceInfo->toArray($noStream) : $this->sourceInfo;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->weight) {
            $res['Weight'] = $this->weight;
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
        if (isset($map['Address'])) {
            $model->address = $map['Address'];
        }

        if (isset($map['AuthConf'])) {
            $model->authConf = authConf::fromMap($map['AuthConf']);
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['Header'])) {
            $model->header = $map['Header'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['InnerType'])) {
            $model->innerType = $map['InnerType'];
        }

        if (isset($map['IpVersionPolicy'])) {
            $model->ipVersionPolicy = $map['IpVersionPolicy'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['SourceInfo'])) {
            $model->sourceInfo = sourceInfo::fromMap($map['SourceInfo']);
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['Weight'])) {
            $model->weight = $map['Weight'];
        }

        return $model;
    }
}
