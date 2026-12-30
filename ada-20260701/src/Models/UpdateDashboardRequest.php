<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class UpdateDashboardRequest extends Model
{
    /**
     * @var string
     */
    public $commitMessage;

    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $expectedRevision;

    /**
     * @var string
     */
    public $filterValues;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $patch;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $sourceUploadId;

    /**
     * @var string
     */
    public $thumbnailUploadId;

    /**
     * @var string
     */
    public $thumbnailVersion;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'commitMessage' => 'CommitMessage',
        'dashboardId' => 'DashboardId',
        'description' => 'Description',
        'expectedRevision' => 'ExpectedRevision',
        'filterValues' => 'FilterValues',
        'name' => 'Name',
        'patch' => 'Patch',
        'source' => 'Source',
        'sourceUploadId' => 'SourceUploadId',
        'thumbnailUploadId' => 'ThumbnailUploadId',
        'thumbnailVersion' => 'ThumbnailVersion',
        'title' => 'Title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->commitMessage) {
            $res['CommitMessage'] = $this->commitMessage;
        }

        if (null !== $this->dashboardId) {
            $res['DashboardId'] = $this->dashboardId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->expectedRevision) {
            $res['ExpectedRevision'] = $this->expectedRevision;
        }

        if (null !== $this->filterValues) {
            $res['FilterValues'] = $this->filterValues;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->patch) {
            $res['Patch'] = $this->patch;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->sourceUploadId) {
            $res['SourceUploadId'] = $this->sourceUploadId;
        }

        if (null !== $this->thumbnailUploadId) {
            $res['ThumbnailUploadId'] = $this->thumbnailUploadId;
        }

        if (null !== $this->thumbnailVersion) {
            $res['ThumbnailVersion'] = $this->thumbnailVersion;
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
        if (isset($map['CommitMessage'])) {
            $model->commitMessage = $map['CommitMessage'];
        }

        if (isset($map['DashboardId'])) {
            $model->dashboardId = $map['DashboardId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ExpectedRevision'])) {
            $model->expectedRevision = $map['ExpectedRevision'];
        }

        if (isset($map['FilterValues'])) {
            $model->filterValues = $map['FilterValues'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Patch'])) {
            $model->patch = $map['Patch'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['SourceUploadId'])) {
            $model->sourceUploadId = $map['SourceUploadId'];
        }

        if (isset($map['ThumbnailUploadId'])) {
            $model->thumbnailUploadId = $map['ThumbnailUploadId'];
        }

        if (isset($map['ThumbnailVersion'])) {
            $model->thumbnailVersion = $map['ThumbnailVersion'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
