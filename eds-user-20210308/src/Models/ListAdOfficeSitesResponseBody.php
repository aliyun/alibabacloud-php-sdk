<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\ListAdOfficeSitesResponseBody\adOfficeSites;

class ListAdOfficeSitesResponseBody extends Model
{
    /**
     * @var adOfficeSites[]
     */
    public $adOfficeSites;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'adOfficeSites' => 'AdOfficeSites',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->adOfficeSites)) {
            Model::validateArray($this->adOfficeSites);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adOfficeSites) {
            if (\is_array($this->adOfficeSites)) {
                $res['AdOfficeSites'] = [];
                $n1 = 0;
                foreach ($this->adOfficeSites as $item1) {
                    $res['AdOfficeSites'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['AdOfficeSites'])) {
            if (!empty($map['AdOfficeSites'])) {
                $model->adOfficeSites = [];
                $n1 = 0;
                foreach ($map['AdOfficeSites'] as $item1) {
                    $model->adOfficeSites[$n1] = adOfficeSites::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
