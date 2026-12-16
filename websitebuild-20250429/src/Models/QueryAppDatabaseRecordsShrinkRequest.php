<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class QueryAppDatabaseRecordsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $cursorShrink;

    /**
     * @var string
     */
    public $filtersShrink;

    /**
     * @var string
     */
    public $includeShrink;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var bool
     */
    public $includeDeletedChildren;

    /**
     * @var bool
     */
    public $needTotal;

    /**
     * @var string
     */
    public $orderByShrink;

    /**
     * @var int
     */
    public $page;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $paginationMode;

    /**
     * @var string
     */
    public $selectShrink;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'cursorShrink' => 'Cursor',
        'filtersShrink' => 'Filters',
        'includeShrink' => 'Include',
        'includeDeleted' => 'IncludeDeleted',
        'includeDeletedChildren' => 'IncludeDeletedChildren',
        'needTotal' => 'NeedTotal',
        'orderByShrink' => 'OrderBy',
        'page' => 'Page',
        'pageSize' => 'PageSize',
        'paginationMode' => 'PaginationMode',
        'selectShrink' => 'Select',
        'table' => 'Table',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->cursorShrink) {
            $res['Cursor'] = $this->cursorShrink;
        }

        if (null !== $this->filtersShrink) {
            $res['Filters'] = $this->filtersShrink;
        }

        if (null !== $this->includeShrink) {
            $res['Include'] = $this->includeShrink;
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->includeDeletedChildren) {
            $res['IncludeDeletedChildren'] = $this->includeDeletedChildren;
        }

        if (null !== $this->needTotal) {
            $res['NeedTotal'] = $this->needTotal;
        }

        if (null !== $this->orderByShrink) {
            $res['OrderBy'] = $this->orderByShrink;
        }

        if (null !== $this->page) {
            $res['Page'] = $this->page;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->paginationMode) {
            $res['PaginationMode'] = $this->paginationMode;
        }

        if (null !== $this->selectShrink) {
            $res['Select'] = $this->selectShrink;
        }

        if (null !== $this->table) {
            $res['Table'] = $this->table;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['Cursor'])) {
            $model->cursorShrink = $map['Cursor'];
        }

        if (isset($map['Filters'])) {
            $model->filtersShrink = $map['Filters'];
        }

        if (isset($map['Include'])) {
            $model->includeShrink = $map['Include'];
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['IncludeDeletedChildren'])) {
            $model->includeDeletedChildren = $map['IncludeDeletedChildren'];
        }

        if (isset($map['NeedTotal'])) {
            $model->needTotal = $map['NeedTotal'];
        }

        if (isset($map['OrderBy'])) {
            $model->orderByShrink = $map['OrderBy'];
        }

        if (isset($map['Page'])) {
            $model->page = $map['Page'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PaginationMode'])) {
            $model->paginationMode = $map['PaginationMode'];
        }

        if (isset($map['Select'])) {
            $model->selectShrink = $map['Select'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
