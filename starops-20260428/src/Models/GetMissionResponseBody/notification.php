<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\MissionConnectorTarget;

class notification extends Model
{
    /**
     * @var string[]
     */
    public $call;

    /**
     * @var MissionConnectorTarget[][]
     */
    public $connector;

    /**
     * @var string[]
     */
    public $contactGroup;

    /**
     * @var string[]
     */
    public $dingtalk;

    /**
     * @var string[]
     */
    public $email;

    /**
     * @var string[]
     */
    public $feishu;

    /**
     * @var string[]
     */
    public $slack;

    /**
     * @var string[]
     */
    public $sms;

    /**
     * @var string[]
     */
    public $webhook;

    /**
     * @var string[]
     */
    public $wechat;
    protected $_name = [
        'call' => 'call',
        'connector' => 'connector',
        'contactGroup' => 'contactGroup',
        'dingtalk' => 'dingtalk',
        'email' => 'email',
        'feishu' => 'feishu',
        'slack' => 'slack',
        'sms' => 'sms',
        'webhook' => 'webhook',
        'wechat' => 'wechat',
    ];

    public function validate()
    {
        if (\is_array($this->call)) {
            Model::validateArray($this->call);
        }
        if (\is_array($this->connector)) {
            Model::validateArray($this->connector);
        }
        if (\is_array($this->contactGroup)) {
            Model::validateArray($this->contactGroup);
        }
        if (\is_array($this->dingtalk)) {
            Model::validateArray($this->dingtalk);
        }
        if (\is_array($this->email)) {
            Model::validateArray($this->email);
        }
        if (\is_array($this->feishu)) {
            Model::validateArray($this->feishu);
        }
        if (\is_array($this->slack)) {
            Model::validateArray($this->slack);
        }
        if (\is_array($this->sms)) {
            Model::validateArray($this->sms);
        }
        if (\is_array($this->webhook)) {
            Model::validateArray($this->webhook);
        }
        if (\is_array($this->wechat)) {
            Model::validateArray($this->wechat);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->call) {
            if (\is_array($this->call)) {
                $res['call'] = [];
                $n1 = 0;
                foreach ($this->call as $item1) {
                    $res['call'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->connector) {
            if (\is_array($this->connector)) {
                $res['connector'] = [];
                foreach ($this->connector as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['connector'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['connector'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->contactGroup) {
            if (\is_array($this->contactGroup)) {
                $res['contactGroup'] = [];
                $n1 = 0;
                foreach ($this->contactGroup as $item1) {
                    $res['contactGroup'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dingtalk) {
            if (\is_array($this->dingtalk)) {
                $res['dingtalk'] = [];
                $n1 = 0;
                foreach ($this->dingtalk as $item1) {
                    $res['dingtalk'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->email) {
            if (\is_array($this->email)) {
                $res['email'] = [];
                $n1 = 0;
                foreach ($this->email as $item1) {
                    $res['email'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->feishu) {
            if (\is_array($this->feishu)) {
                $res['feishu'] = [];
                $n1 = 0;
                foreach ($this->feishu as $item1) {
                    $res['feishu'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->slack) {
            if (\is_array($this->slack)) {
                $res['slack'] = [];
                $n1 = 0;
                foreach ($this->slack as $item1) {
                    $res['slack'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sms) {
            if (\is_array($this->sms)) {
                $res['sms'] = [];
                $n1 = 0;
                foreach ($this->sms as $item1) {
                    $res['sms'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->webhook) {
            if (\is_array($this->webhook)) {
                $res['webhook'] = [];
                $n1 = 0;
                foreach ($this->webhook as $item1) {
                    $res['webhook'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->wechat) {
            if (\is_array($this->wechat)) {
                $res['wechat'] = [];
                $n1 = 0;
                foreach ($this->wechat as $item1) {
                    $res['wechat'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['call'])) {
            if (!empty($map['call'])) {
                $model->call = [];
                $n1 = 0;
                foreach ($map['call'] as $item1) {
                    $model->call[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['connector'])) {
            if (!empty($map['connector'])) {
                $model->connector = [];
                foreach ($map['connector'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->connector[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->connector[$key1][$n2] = MissionConnectorTarget::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['contactGroup'])) {
            if (!empty($map['contactGroup'])) {
                $model->contactGroup = [];
                $n1 = 0;
                foreach ($map['contactGroup'] as $item1) {
                    $model->contactGroup[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['dingtalk'])) {
            if (!empty($map['dingtalk'])) {
                $model->dingtalk = [];
                $n1 = 0;
                foreach ($map['dingtalk'] as $item1) {
                    $model->dingtalk[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['email'])) {
            if (!empty($map['email'])) {
                $model->email = [];
                $n1 = 0;
                foreach ($map['email'] as $item1) {
                    $model->email[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['feishu'])) {
            if (!empty($map['feishu'])) {
                $model->feishu = [];
                $n1 = 0;
                foreach ($map['feishu'] as $item1) {
                    $model->feishu[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['slack'])) {
            if (!empty($map['slack'])) {
                $model->slack = [];
                $n1 = 0;
                foreach ($map['slack'] as $item1) {
                    $model->slack[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['sms'])) {
            if (!empty($map['sms'])) {
                $model->sms = [];
                $n1 = 0;
                foreach ($map['sms'] as $item1) {
                    $model->sms[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['webhook'])) {
            if (!empty($map['webhook'])) {
                $model->webhook = [];
                $n1 = 0;
                foreach ($map['webhook'] as $item1) {
                    $model->webhook[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['wechat'])) {
            if (!empty($map['wechat'])) {
                $model->wechat = [];
                $n1 = 0;
                foreach ($map['wechat'] as $item1) {
                    $model->wechat[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
