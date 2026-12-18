<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class GetDashboardRequest extends Model
{
    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $dashboardVersion;

    /**
     * @var bool
     */
    public $includeContent;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'dashboardId' => 'DashboardId',
        'dashboardVersion' => 'DashboardVersion',
        'includeContent' => 'IncludeContent',
        'name' => 'Name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dashboardId) {
            $res['DashboardId'] = $this->dashboardId;
        }

        if (null !== $this->dashboardVersion) {
            $res['DashboardVersion'] = $this->dashboardVersion;
        }

        if (null !== $this->includeContent) {
            $res['IncludeContent'] = $this->includeContent;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['DashboardId'])) {
            $model->dashboardId = $map['DashboardId'];
        }

        if (isset($map['DashboardVersion'])) {
            $model->dashboardVersion = $map['DashboardVersion'];
        }

        if (isset($map['IncludeContent'])) {
            $model->includeContent = $map['IncludeContent'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
