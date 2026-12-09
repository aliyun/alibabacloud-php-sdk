<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeContainerFieldStatisticsResponseBody\containerGroupedFields;

use AlibabaCloud\Dara\Model;

class vendorSummaries extends Model
{
    /**
     * @var int
     */
    public $clusterCount;

    /**
     * @var int
     */
    public $pendingInstallCount;

    /**
     * @var int
     */
    public $vendor;
    protected $_name = [
        'clusterCount' => 'ClusterCount',
        'pendingInstallCount' => 'PendingInstallCount',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clusterCount) {
            $res['ClusterCount'] = $this->clusterCount;
        }

        if (null !== $this->pendingInstallCount) {
            $res['PendingInstallCount'] = $this->pendingInstallCount;
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['ClusterCount'])) {
            $model->clusterCount = $map['ClusterCount'];
        }

        if (isset($map['PendingInstallCount'])) {
            $model->pendingInstallCount = $map['PendingInstallCount'];
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
