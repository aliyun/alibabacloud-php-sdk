<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneProgress;

use AlibabaCloud\Dara\Model;

class cloneProgress extends Model
{
    /**
     * @var int
     */
    public $failed;

    /**
     * @var string[]
     */
    public $failures;

    /**
     * @var int
     */
    public $success;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'failed' => 'Failed',
        'failures' => 'Failures',
        'success' => 'Success',
        'total' => 'Total',
    ];

    public function validate()
    {
        if (\is_array($this->failures)) {
            Model::validateArray($this->failures);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->failed) {
            $res['Failed'] = $this->failed;
        }

        if (null !== $this->failures) {
            if (\is_array($this->failures)) {
                $res['Failures'] = [];
                foreach ($this->failures as $key1 => $value1) {
                    $res['Failures'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->total) {
            $res['Total'] = $this->total;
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
        if (isset($map['Failed'])) {
            $model->failed = $map['Failed'];
        }

        if (isset($map['Failures'])) {
            if (!empty($map['Failures'])) {
                $model->failures = [];
                foreach ($map['Failures'] as $key1 => $value1) {
                    $model->failures[$key1] = $value1;
                }
            }
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['Total'])) {
            $model->total = $map['Total'];
        }

        return $model;
    }
}
