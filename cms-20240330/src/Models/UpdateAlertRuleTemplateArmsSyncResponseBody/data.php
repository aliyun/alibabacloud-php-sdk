<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRuleTemplateArmsSyncResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $convertFailed;

    /**
     * @var int
     */
    public $failed;

    /**
     * @var int
     */
    public $skipped;

    /**
     * @var int
     */
    public $success;

    /**
     * @var int
     */
    public $total;

    /**
     * @var int
     */
    public $updated;
    protected $_name = [
        'convertFailed' => 'convertFailed',
        'failed' => 'failed',
        'skipped' => 'skipped',
        'success' => 'success',
        'total' => 'total',
        'updated' => 'updated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->convertFailed) {
            $res['convertFailed'] = $this->convertFailed;
        }

        if (null !== $this->failed) {
            $res['failed'] = $this->failed;
        }

        if (null !== $this->skipped) {
            $res['skipped'] = $this->skipped;
        }

        if (null !== $this->success) {
            $res['success'] = $this->success;
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
        }

        if (null !== $this->updated) {
            $res['updated'] = $this->updated;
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
        if (isset($map['convertFailed'])) {
            $model->convertFailed = $map['convertFailed'];
        }

        if (isset($map['failed'])) {
            $model->failed = $map['failed'];
        }

        if (isset($map['skipped'])) {
            $model->skipped = $map['skipped'];
        }

        if (isset($map['success'])) {
            $model->success = $map['success'];
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        if (isset($map['updated'])) {
            $model->updated = $map['updated'];
        }

        return $model;
    }
}
