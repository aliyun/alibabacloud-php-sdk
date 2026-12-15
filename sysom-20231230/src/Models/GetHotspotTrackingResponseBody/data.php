<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotTrackingResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotTrackingResponseBody\data\flame;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotTrackingResponseBody\data\series;

class data extends Model
{
    /**
     * @var string
     */
    public $cgroup;

    /**
     * @var flame
     */
    public $flame;

    /**
     * @var string
     */
    public $podScope;

    /**
     * @var series
     */
    public $series;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'cgroup' => 'cgroup',
        'flame' => 'flame',
        'podScope' => 'podScope',
        'series' => 'series',
        'table' => 'table',
    ];

    public function validate()
    {
        if (null !== $this->flame) {
            $this->flame->validate();
        }
        if (null !== $this->series) {
            $this->series->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cgroup) {
            $res['cgroup'] = $this->cgroup;
        }

        if (null !== $this->flame) {
            $res['flame'] = null !== $this->flame ? $this->flame->toArray($noStream) : $this->flame;
        }

        if (null !== $this->podScope) {
            $res['podScope'] = $this->podScope;
        }

        if (null !== $this->series) {
            $res['series'] = null !== $this->series ? $this->series->toArray($noStream) : $this->series;
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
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
        if (isset($map['cgroup'])) {
            $model->cgroup = $map['cgroup'];
        }

        if (isset($map['flame'])) {
            $model->flame = flame::fromMap($map['flame']);
        }

        if (isset($map['podScope'])) {
            $model->podScope = $map['podScope'];
        }

        if (isset($map['series'])) {
            $model->series = series::fromMap($map['series']);
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        return $model;
    }
}
