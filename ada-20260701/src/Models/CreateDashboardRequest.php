<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class CreateDashboardRequest extends Model
{
    /**
     * @var string
     */
    public $commitMessage;

    /**
     * @var string
     */
    public $description;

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
    public $source;

    /**
     * @var string
     */
    public $sourceUploadId;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'commitMessage' => 'CommitMessage',
        'description' => 'Description',
        'filterValues' => 'FilterValues',
        'name' => 'Name',
        'source' => 'Source',
        'sourceUploadId' => 'SourceUploadId',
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

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->filterValues) {
            $res['FilterValues'] = $this->filterValues;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->sourceUploadId) {
            $res['SourceUploadId'] = $this->sourceUploadId;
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

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['FilterValues'])) {
            $model->filterValues = $map['FilterValues'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['SourceUploadId'])) {
            $model->sourceUploadId = $map['SourceUploadId'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
