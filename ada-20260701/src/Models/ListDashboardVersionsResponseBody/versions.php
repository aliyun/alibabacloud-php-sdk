<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDashboardVersionsResponseBody;

use AlibabaCloud\Dara\Model;

class versions extends Model
{
    /**
     * @var string
     */
    public $changeOrigin;

    /**
     * @var string
     */
    public $commitMessage;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $restoredFromVersion;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'changeOrigin' => 'ChangeOrigin',
        'commitMessage' => 'CommitMessage',
        'gmtCreate' => 'GmtCreate',
        'restoredFromVersion' => 'RestoredFromVersion',
        'version' => 'Version',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->changeOrigin) {
            $res['ChangeOrigin'] = $this->changeOrigin;
        }

        if (null !== $this->commitMessage) {
            $res['CommitMessage'] = $this->commitMessage;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->restoredFromVersion) {
            $res['RestoredFromVersion'] = $this->restoredFromVersion;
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
        if (isset($map['ChangeOrigin'])) {
            $model->changeOrigin = $map['ChangeOrigin'];
        }

        if (isset($map['CommitMessage'])) {
            $model->commitMessage = $map['CommitMessage'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['RestoredFromVersion'])) {
            $model->restoredFromVersion = $map['RestoredFromVersion'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
