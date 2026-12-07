<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models\ListAdOfficeSitesResponseBody;

use AlibabaCloud\Dara\Model;

class adOfficeSites extends Model
{
    /**
     * @var string
     */
    public $adDomain;

    /**
     * @var string
     */
    public $adName;

    /**
     * @var string
     */
    public $adRegionId;

    /**
     * @var bool
     */
    public $isSupportAdvancedFeatures;

    /**
     * @var string
     */
    public $workspaceName;
    protected $_name = [
        'adDomain' => 'AdDomain',
        'adName' => 'AdName',
        'adRegionId' => 'AdRegionId',
        'isSupportAdvancedFeatures' => 'IsSupportAdvancedFeatures',
        'workspaceName' => 'WorkspaceName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adDomain) {
            $res['AdDomain'] = $this->adDomain;
        }

        if (null !== $this->adName) {
            $res['AdName'] = $this->adName;
        }

        if (null !== $this->adRegionId) {
            $res['AdRegionId'] = $this->adRegionId;
        }

        if (null !== $this->isSupportAdvancedFeatures) {
            $res['IsSupportAdvancedFeatures'] = $this->isSupportAdvancedFeatures;
        }

        if (null !== $this->workspaceName) {
            $res['WorkspaceName'] = $this->workspaceName;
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
        if (isset($map['AdDomain'])) {
            $model->adDomain = $map['AdDomain'];
        }

        if (isset($map['AdName'])) {
            $model->adName = $map['AdName'];
        }

        if (isset($map['AdRegionId'])) {
            $model->adRegionId = $map['AdRegionId'];
        }

        if (isset($map['IsSupportAdvancedFeatures'])) {
            $model->isSupportAdvancedFeatures = $map['IsSupportAdvancedFeatures'];
        }

        if (isset($map['WorkspaceName'])) {
            $model->workspaceName = $map['WorkspaceName'];
        }

        return $model;
    }
}
