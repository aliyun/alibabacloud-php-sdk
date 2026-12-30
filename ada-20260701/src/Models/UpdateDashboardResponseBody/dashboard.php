<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\UpdateDashboardResponseBody;

use AlibabaCloud\Dara\Model;

class dashboard extends Model
{
    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $latestVersion;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $permission;

    /**
     * @var string
     */
    public $publishedVersion;

    /**
     * @var string
     */
    public $revision;

    /**
     * @var string
     */
    public $thumbnailUrl;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'dashboardId' => 'DashboardId',
        'description' => 'Description',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'latestVersion' => 'LatestVersion',
        'name' => 'Name',
        'permission' => 'Permission',
        'publishedVersion' => 'PublishedVersion',
        'revision' => 'Revision',
        'thumbnailUrl' => 'ThumbnailUrl',
        'title' => 'Title',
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

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->latestVersion) {
            $res['LatestVersion'] = $this->latestVersion;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->permission) {
            $res['Permission'] = $this->permission;
        }

        if (null !== $this->publishedVersion) {
            $res['PublishedVersion'] = $this->publishedVersion;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->thumbnailUrl) {
            $res['ThumbnailUrl'] = $this->thumbnailUrl;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['LatestVersion'])) {
            $model->latestVersion = $map['LatestVersion'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Permission'])) {
            $model->permission = $map['Permission'];
        }

        if (isset($map['PublishedVersion'])) {
            $model->publishedVersion = $map['PublishedVersion'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['ThumbnailUrl'])) {
            $model->thumbnailUrl = $map['ThumbnailUrl'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
