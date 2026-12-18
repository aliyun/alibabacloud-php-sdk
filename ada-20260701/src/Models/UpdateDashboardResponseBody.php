<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateDashboardResponseBody\dashboard;

class UpdateDashboardResponseBody extends Model
{
    /**
     * @var dashboard
     */
    public $dashboard;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $revision;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'dashboard' => 'Dashboard',
        'requestId' => 'RequestId',
        'revision' => 'Revision',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (null !== $this->dashboard) {
            $this->dashboard->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dashboard) {
            $res['Dashboard'] = null !== $this->dashboard ? $this->dashboard->toArray($noStream) : $this->dashboard;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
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
        if (isset($map['Dashboard'])) {
            $model->dashboard = dashboard::fromMap($map['Dashboard']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
