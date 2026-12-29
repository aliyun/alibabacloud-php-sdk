<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SearchMediaRequest extends Model
{
    /**
     * @var string
     */
    public $bizConfig;

    /**
     * @var int
     */
    public $categoryId;

    /**
     * @var bool
     */
    public $isPublicAsset;

    /**
     * @var string
     */
    public $match;

    /**
     * @var int
     */
    public $pageNo;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $scrollToken;

    /**
     * @var string
     */
    public $sortBy;
    protected $_name = [
        'bizConfig' => 'BizConfig',
        'categoryId' => 'CategoryId',
        'isPublicAsset' => 'IsPublicAsset',
        'match' => 'Match',
        'pageNo' => 'PageNo',
        'pageSize' => 'PageSize',
        'projectId' => 'ProjectId',
        'scrollToken' => 'ScrollToken',
        'sortBy' => 'SortBy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizConfig) {
            $res['BizConfig'] = $this->bizConfig;
        }

        if (null !== $this->categoryId) {
            $res['CategoryId'] = $this->categoryId;
        }

        if (null !== $this->isPublicAsset) {
            $res['IsPublicAsset'] = $this->isPublicAsset;
        }

        if (null !== $this->match) {
            $res['Match'] = $this->match;
        }

        if (null !== $this->pageNo) {
            $res['PageNo'] = $this->pageNo;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->scrollToken) {
            $res['ScrollToken'] = $this->scrollToken;
        }

        if (null !== $this->sortBy) {
            $res['SortBy'] = $this->sortBy;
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
        if (isset($map['BizConfig'])) {
            $model->bizConfig = $map['BizConfig'];
        }

        if (isset($map['CategoryId'])) {
            $model->categoryId = $map['CategoryId'];
        }

        if (isset($map['IsPublicAsset'])) {
            $model->isPublicAsset = $map['IsPublicAsset'];
        }

        if (isset($map['Match'])) {
            $model->match = $map['Match'];
        }

        if (isset($map['PageNo'])) {
            $model->pageNo = $map['PageNo'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ScrollToken'])) {
            $model->scrollToken = $map['ScrollToken'];
        }

        if (isset($map['SortBy'])) {
            $model->sortBy = $map['SortBy'];
        }

        return $model;
    }
}
