<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListKnowledgeFilesResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $digest;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string
     */
    public $knowledgeBaseId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $parseStatus;

    /**
     * @var string
     */
    public $relativePath;

    /**
     * @var int
     */
    public $sizeBytes;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'digest' => 'Digest',
        'fileId' => 'FileId',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'name' => 'Name',
        'parseStatus' => 'ParseStatus',
        'relativePath' => 'RelativePath',
        'sizeBytes' => 'SizeBytes',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->digest) {
            $res['Digest'] = $this->digest;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->parseStatus) {
            $res['ParseStatus'] = $this->parseStatus;
        }

        if (null !== $this->relativePath) {
            $res['RelativePath'] = $this->relativePath;
        }

        if (null !== $this->sizeBytes) {
            $res['SizeBytes'] = $this->sizeBytes;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Digest'])) {
            $model->digest = $map['Digest'];
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ParseStatus'])) {
            $model->parseStatus = $map['ParseStatus'];
        }

        if (isset($map['RelativePath'])) {
            $model->relativePath = $map['RelativePath'];
        }

        if (isset($map['SizeBytes'])) {
            $model->sizeBytes = $map['SizeBytes'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
