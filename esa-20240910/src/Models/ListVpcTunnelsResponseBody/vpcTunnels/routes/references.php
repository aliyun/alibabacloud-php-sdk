<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models\ListVpcTunnelsResponseBody\vpcTunnels\routes;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ESA\V20240910\Models\ListVpcTunnelsResponseBody\vpcTunnels\routes\references\originPools;
use AlibabaCloud\SDK\ESA\V20240910\Models\ListVpcTunnelsResponseBody\vpcTunnels\routes\references\records;

class references extends Model
{
    /**
     * @var originPools[]
     */
    public $originPools;

    /**
     * @var records[]
     */
    public $records;

    /**
     * @var int
     */
    public $siteId;

    /**
     * @var string
     */
    public $siteName;
    protected $_name = [
        'originPools' => 'OriginPools',
        'records' => 'Records',
        'siteId' => 'SiteId',
        'siteName' => 'SiteName',
    ];

    public function validate()
    {
        if (\is_array($this->originPools)) {
            Model::validateArray($this->originPools);
        }
        if (\is_array($this->records)) {
            Model::validateArray($this->records);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->originPools) {
            if (\is_array($this->originPools)) {
                $res['OriginPools'] = [];
                $n1 = 0;
                foreach ($this->originPools as $item1) {
                    $res['OriginPools'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->records) {
            if (\is_array($this->records)) {
                $res['Records'] = [];
                $n1 = 0;
                foreach ($this->records as $item1) {
                    $res['Records'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->siteId) {
            $res['SiteId'] = $this->siteId;
        }

        if (null !== $this->siteName) {
            $res['SiteName'] = $this->siteName;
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
        if (isset($map['OriginPools'])) {
            if (!empty($map['OriginPools'])) {
                $model->originPools = [];
                $n1 = 0;
                foreach ($map['OriginPools'] as $item1) {
                    $model->originPools[$n1] = originPools::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Records'])) {
            if (!empty($map['Records'])) {
                $model->records = [];
                $n1 = 0;
                foreach ($map['Records'] as $item1) {
                    $model->records[$n1] = records::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SiteId'])) {
            $model->siteId = $map['SiteId'];
        }

        if (isset($map['SiteName'])) {
            $model->siteName = $map['SiteName'];
        }

        return $model;
    }
}
