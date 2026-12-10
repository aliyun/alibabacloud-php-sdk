<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Appstreamcenter\V20210901\Models\ListModelProvidersForRoutingResponseBody\data;

use AlibabaCloud\Dara\Model;

class providerList extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $providerName;

    /**
     * @var string
     */
    public $providerType;
    protected $_name = [
        'name' => 'Name',
        'providerName' => 'ProviderName',
        'providerType' => 'ProviderType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->providerName) {
            $res['ProviderName'] = $this->providerName;
        }

        if (null !== $this->providerType) {
            $res['ProviderType'] = $this->providerType;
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
        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ProviderName'])) {
            $model->providerName = $map['ProviderName'];
        }

        if (isset($map['ProviderType'])) {
            $model->providerType = $map['ProviderType'];
        }

        return $model;
    }
}
