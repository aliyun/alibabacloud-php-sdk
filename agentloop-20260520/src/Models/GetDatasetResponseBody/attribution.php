<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetDatasetResponseBody;

use AlibabaCloud\Dara\Model;

class attribution extends Model
{
    /**
     * @var string
     */
    public $author;

    /**
     * @var string
     */
    public $catalogId;

    /**
     * @var string
     */
    public $license;

    /**
     * @var string
     */
    public $licenseText;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $notice;

    /**
     * @var string
     */
    public $releaseId;

    /**
     * @var string
     */
    public $sha256;

    /**
     * @var string
     */
    public $sourceUrl;

    /**
     * @var string
     */
    public $variantId;
    protected $_name = [
        'author' => 'author',
        'catalogId' => 'catalogId',
        'license' => 'license',
        'licenseText' => 'licenseText',
        'name' => 'name',
        'notice' => 'notice',
        'releaseId' => 'releaseId',
        'sha256' => 'sha256',
        'sourceUrl' => 'sourceUrl',
        'variantId' => 'variantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->author) {
            $res['author'] = $this->author;
        }

        if (null !== $this->catalogId) {
            $res['catalogId'] = $this->catalogId;
        }

        if (null !== $this->license) {
            $res['license'] = $this->license;
        }

        if (null !== $this->licenseText) {
            $res['licenseText'] = $this->licenseText;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->notice) {
            $res['notice'] = $this->notice;
        }

        if (null !== $this->releaseId) {
            $res['releaseId'] = $this->releaseId;
        }

        if (null !== $this->sha256) {
            $res['sha256'] = $this->sha256;
        }

        if (null !== $this->sourceUrl) {
            $res['sourceUrl'] = $this->sourceUrl;
        }

        if (null !== $this->variantId) {
            $res['variantId'] = $this->variantId;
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
        if (isset($map['author'])) {
            $model->author = $map['author'];
        }

        if (isset($map['catalogId'])) {
            $model->catalogId = $map['catalogId'];
        }

        if (isset($map['license'])) {
            $model->license = $map['license'];
        }

        if (isset($map['licenseText'])) {
            $model->licenseText = $map['licenseText'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['notice'])) {
            $model->notice = $map['notice'];
        }

        if (isset($map['releaseId'])) {
            $model->releaseId = $map['releaseId'];
        }

        if (isset($map['sha256'])) {
            $model->sha256 = $map['sha256'];
        }

        if (isset($map['sourceUrl'])) {
            $model->sourceUrl = $map['sourceUrl'];
        }

        if (isset($map['variantId'])) {
            $model->variantId = $map['variantId'];
        }

        return $model;
    }
}
