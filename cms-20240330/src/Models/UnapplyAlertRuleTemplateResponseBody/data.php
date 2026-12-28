<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\UnapplyAlertRuleTemplateResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleTemplate;

class data extends Model
{
    /**
     * @var string
     */
    public $convertFailed;

    /**
     * @var AlertRuleTemplate[]
     */
    public $data;

    /**
     * @var string
     */
    public $failed;

    /**
     * @var string[]
     */
    public $messages;

    /**
     * @var string
     */
    public $skipped;

    /**
     * @var string
     */
    public $success;

    /**
     * @var string
     */
    public $total;

    /**
     * @var string
     */
    public $updated;
    protected $_name = [
        'convertFailed' => 'convertFailed',
        'data' => 'data',
        'failed' => 'failed',
        'messages' => 'messages',
        'skipped' => 'skipped',
        'success' => 'success',
        'total' => 'total',
        'updated' => 'updated',
    ];

    public function validate()
    {
        if (\is_array($this->data)) {
            Model::validateArray($this->data);
        }
        if (\is_array($this->messages)) {
            Model::validateArray($this->messages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->convertFailed) {
            $res['convertFailed'] = $this->convertFailed;
        }

        if (null !== $this->data) {
            if (\is_array($this->data)) {
                $res['data'] = [];
                $n1 = 0;
                foreach ($this->data as $item1) {
                    $res['data'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->failed) {
            $res['failed'] = $this->failed;
        }

        if (null !== $this->messages) {
            if (\is_array($this->messages)) {
                $res['messages'] = [];
                $n1 = 0;
                foreach ($this->messages as $item1) {
                    $res['messages'][$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['data'])) {
            if (!empty($map['data'])) {
                $model->data = [];
                $n1 = 0;
                foreach ($map['data'] as $item1) {
                    $model->data[$n1] = AlertRuleTemplate::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['failed'])) {
            $model->failed = $map['failed'];
        }

        if (isset($map['messages'])) {
            if (!empty($map['messages'])) {
                $model->messages = [];
                $n1 = 0;
                foreach ($map['messages'] as $item1) {
                    $model->messages[$n1] = $item1;
                    ++$n1;
                }
            }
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
