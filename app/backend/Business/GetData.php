<?php

namespace app\backend\business;

use app\backend\Model\Finance as FinanceModel;
use think\facade\Db;

class GetData
{
    /**
     * 乐刷密钥
     * @var string[]
     */
    private $sign_key = ['brush' => "6aa647e5003343328976564758fbf035", 'happy' => "474A2609FCE7C9486881F270F16F331F", 'happy_curl' => "12C306E1F1FB465D953ABF7CCF1081C4"];
    /**
     * 乐Epay公钥
     * @var string
     */
    private $public_key = 'MFwwDQYJKoZIhvcNAQEBBQADSwAwSAJBAKx3yaBjWYxNstZAzTElz0ynTUuc4C8HS4zjJdn6bBKiot/io26mtSQztEeLDvTr7eVPJYePc1CqYylTTK5eTi8CAwEAAQ==';
    /**
     * 乐Epay私钥
     * @var string
     */
    private $private_key = '-----BEGIN RSA PRIVATE KEY-----
MIIBVQIBADANBgkqhkiG9w0BAQEFAASCAT8wggE7AgEAAkEAre5oPkvXkgMJsezN
zfz2DFAjMHe48zZWkbhA8xU29x+JPZzc2gRkwE7YFOwhAi2NzbB3+wNKLGpScYST
Z0JXIwIDAQABAkEApfmKOmBPTwNdHg+2eOn6tddHLToiINzqkVW9jPnioMBBkVBt
X9T8355YR1L5nenTQ09HBN/O6PqB2N8BBgG3YQIhANOmZDZEC7wUHCO6tABvhh6f
Tfed2au3DqvyL7MvwldzAiEA0mCo5wgvZtftbW04UNbSBIeuWxBWZed9YIKcatyc
NZECIQCvw5mrOx0npuergEwlpHgUDCW6gfsXUCE+CBU20G2rIwIgMOH83RHt0bvC
k3aZa08/JYZRYR9+s9cCLvaqWbpBIcECIDGOaVQ8O+sD/l5nGSkVR/iu3cIi2aTz
rTI/kZaVLC7q
-----END RSA PRIVATE KEY-----';

    /**
     * 安易付
     * @var string
     */
    public $anyifu_private_key = "MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCvB9FOEUyLIyDnvdygKKEyO8SoUzn8/LrVIDE9soxabbPQ1kxVGTEJ6rbpMR8QN5fnNjsEFUrElWeaMCdr3ejJ7JYPVROTIAmvsBvOqr/2UgzlcgAdLGPAaxN6sehUtm0nsnpKPwxVeoj66FDDdWddAS7nzzs7x6JZ3UGsUNgd7JnArn6buc5qaDOvpOAEiQK3dbFrm3EM0uwoXCBis7dgPaYNLsdnoxSO9A75XKdP/gcy++akNc+wOX3GrPKl7dv2pQZd1Py7uTlEM4yQ1kjwtkAuhd3RDfFnNqQ1Vgpo2/x5jO6X8UNhE5DMJx6gZ5Qziq1OzGx4PBx3DdPO9jgbAgMBAAECggEANuN0t86k+l0hzIq1zWPwaRhlK4QuAzAeRwe5aWe8q/8LDMqnVWh5AGsiwS4uV5+Xe2J+T2F9+PgBbVD8i88jWW9f/57mbJT3dKj9j2nsmQpSEQIXFw78mTL7ANcZzLcItBI8V1w+OfAbVNPVv/XpXDkqxHcwVCbeut+v4KHZpEgxWg9t6hh5XaNVSJs7X2vq6kXYTmNEIrqIki1DblLpsBu5fJy7Z6hMW8yT0ob2C7sdiCk2B8rwRH9+LDS/ijnJ7pgfWt9XzzUbaj4hiF03TPiG7OYeu8odRL+eMIL3b/12vohTVejDoXocniKo/9jcoWI/OV+vlgKBLgWavVPvgQKBgQDfbErD/vjpMzYJ2ngGBTJwkAcmIcTVmC5XkzfOtZT8R7cm1elQPADfBaiqc4yjcmlHheg0Vmx2bqLGqqTqm2b+EYkC0IONs4N28WxRxP9zWAPJ8dmIlEj0sztv7ZbVBBo2qox0s/xwHfh6NxR/WvXVNXgKlQJG/9FQJ1vkATaxswKBgQDIjS4eJLIapr67kjRGlR7Wb8Sb+hL2qPm9YVncWAoz7udvqpaUgy33s9VQAYrzY8twz/hQu/yq4FVpVjC90J0i8ola6FCA4y3BIrpT7TzHt8o6xzkXutDVDoB/tqSAyqMyLXs4pFQruR6AAjK4WgxyO/gfCx4KGG2ysd15YiSb+QKBgF9jEJiVJxgI8S1LxKptVZeRJjw1dp/qlP52sADkrXL3+03tTesfcw/EjroXExhFJIWQug5+R1hY68391OME7ffS7Lfy5fd9iMcjU6elf5pzHUr+om0ZQfyW+O1Udm0Dj11/eu/oWAJWCVvEYE/vOb2JUnLSI2LEnUynQSgbDIrZAoGASTkCtY7AWGq5CNMAsySO9cwpBKnxco2PYU3B+WlLkFqRtXubLu4WQnIuV9+4U9UD2lSUXSXFwr3VcXg+o48fUDstWzum6OgJNJLxZOMhZen8tCk49ykGRkPdNsQAm+VgYFmqu6uD79LPB/3FdvmpwauTlAIDHbx9kNjP/BmRNEECgYEA0N0sjf7EIY8q6yUt6i0K7ELARrZq3sK2x+3Ac/u9kPN9Wa/MRma1dBo+Ev5YRGrzyEYuzHcjAC5dWCaWFLwuYEnygiCFLMLmFD7QaEplwYKrPtK9AWIrF6G0+z41Q23rbjIslEBqo4EssaygA9Rmc8l6LwKNeEsWObk/sGsoVyU=";
    private $collect_key = "-----BEGIN RSA PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCxp3sPnhCQ5Ru1
q6DW9SKwAKUHGNwQq+vyWTkz0yrvGa+WEjpUkr/vfdnVXWL2mAlVK+D08h04KMWK
sXZcqL6wIgCnM8yXATJ7vZygYS9yzCtmifsH4auIUP+4yaqDmRuBTCh20G4IEnpk
88MuM1g3qgEUhMGhvQFiMGfspZIo8ZBExjTHfKQkP/hJw2fL1QHQmBt/h5CkIreS
GixlBERfpBUjUc5WST+FQYJ4T5DzRwWr/F7O6MuOYiYBAlSvKivAWcmSwi5sD8GC
3hgaLb78xtTTmVFy869RYSZk6XYztJsd6FSLdWbr84OyIFU419dVkrEbMRB3PcWF
043BcvLjAgMBAAECggEAd/NXWfIlyU+IaB+cF8eoRiIJS0NzwyXxx86Kmv1nrc0w
Cyn/jH8RbUkSPcgyO8Hn+0QHPhwDspmE1+J+wo2FQzOSMVL+Pq8mQPqDuJ4mBWLp
ovBjOK0cvovCPiicIwLL2X9sitysjnK7hVI5ZQZx+BOnaw1AGE6fkoaQhO4+Q7nD
+qVTxQ2mNKX36cSwaCvQ0sidksWU15rttPH65yn2yfcPmCUPZ+BACM6TGt2Cd4bo
yHt4Bb6OB1ibwI3EndcxPOKkNDYbQYxHGLoT6ydhq5PUsXUr/jr39ZXJP5V2M/B6
I6SXjhCkHZHPhrW4qT0OfM8VkdqgqIpq1rQEA2A98QKBgQD2BmHGOywbIZrOQMDp
QawsxDfWdGOZBn3o+yABTXDZ0uw4UzXi7A6JaYuYsxUe6KF5a4h5iuiBzEccfeS5
IobcAn5NwlLuCLQCe2DYm9Rt6ji2gWT100fWQiFBo2LOZrmvMg7nGRvrjFJYYMII
AfBgxMZo9nXDbQObLB2Od0Rb5QKBgQC423HCP25hT0+keh7jOOXSLOSLAMcyPL27
7VSg2ewsum9Ca01RMkCurH2Bw+3IS2k6eWDzmDhoLY7sEd18745ooSyrHCajKyOx
w3VyGKij3cXaQVjO/Hw43HHIAbFLYMeDSZcb/009Of2ioY6fyddS3vuvOIEzrpTn
5NTFW/P3JwKBgGBlE74lxRxESHFzsaIzFxDbOL2QEM4OWxsD+gBIpWTTXbab88sb
jn6MmiOUVzwrDcmTNn/Yy0zAC0TAlvNq8cgWOgKhlvio9E7cpI96TvtaACqR/ErN
I6JxerJLIBWa7joUtP4bOnNKIaF7F8snZ1WjA9JwbqfJeNY9rL77QA95AoGASjP0
Rxf1M+SFQK2wpl8ZibNxjgai7xyIwN30oZi4f//aV1wBLj2wzyz4OFWwpjz3IXzF
mSKaSd83xrUpJlR24rMH3iuvqsHPUzT1ePZDA3wrRoACqRuataxvk+xyAaL4k0+/
84IYvCICGP0m5ic8YsyVVPGmk1tZ9HfbnNlbZfMCgYEAqGbZF1RWQ3IAMV0hBgGO
7jlC4VgXN4wUH+4smjE9MFKVkV0vbhwPg7Saak8eNryC2AK+D/rqFp43oO3OxdoK
6ZDJ2/7PR56WzWEaC/GETSsNdvycEhgPTZCOuB9A5wZ8TVlRjQRW3dNddC3WAuig
5C4y5d2B8XHHdPCYSqrxppA=
-----END RSA PRIVATE KEY-----";

    private $public_keys = 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCDE8NmlHcvck88n2J7Fro3uRrDyd8BFieRC1rRmcGfQjgYGQtBsWbwKstm7szQsMhDeX5Wt7QnJiFADlRGMFPz3WjKfbiip2Wne1Kh+pnDDuppoS8geDDKxXgQi15asej5ke0CLX9LeQ1j64N313gB/712jNRdOT2sB31gC/P2PwIDAQAB';
    private $private_keys = "MIICdgIBADANBgkqhkiG9w0BAQEFAASCAmAwggJcAgEAAoGBALgsqWNgjvMTO2wzThczhiEQrDWSaK2uXvwpJW85hMp98MlFBbMxAD6L/AMGPjmpeajHxx3016busymva5wTmQ5eUExh7hlGJh1tVYkwfLBJgZxVOFQrE3+LvL2Da/R+TLDfjHXabzv3r0SOGUoN0YLZP+xgiR/PoUFf1DSxuKrDAgMBAAECgYBKxZ8TgI0otIMof3/RvZJT9D/mFAW5lZRsjYvsJw75Yr4SCJqy0E8IFa7/z1YN9Pc2hb0aNWAkHr7QSq7Gk9JMKIVr+5Dg1z16tvAVMvQ/9MVooyp8jEZhqjOe8buBgC4SO1a/pj3ujAYicDHpkkN4Ap+7zRYtMPHaVJRrmDUEiQJBAPRaNhKSEefENsBmuEmhWCWz1x0F8TxMW9ajifcmlCTVtFGjxCtY5PxWD3cZemUgOlDe1vpXGSdxK9jrXfcmBvUCQQDA9BwhkmzMNYbrBcWMS2+bR8ljxYMSKCxVEqXPTzoARwABJ+NtZT96E6ExtItQx7zCiMI5CrM8twX761kr46fXAkBgmc1ouBCWFM8kbzeJ/Fwxw5BWbAP7t6BTEaI4cCr/CPFZmSmzjVgxngBNMGhf1EbZs88/dvF901LnVd13GLSFAkEAsK2VKKRz3NTSclc5mQnl6tBjtmi/aJvCZC+MBfRsjp50gZpto9jGs9hPjDzeKByMWbBx71s93cVUxGSupQJyxwJAOXDh3TIa455zjbbIwrZVauEbdmaPo1Yiezd+c2BQbeZMbQaLHFdwfI/hR0SHy6XdMIyItW3Ktb/xvjOYqRCYkw==";
    private $private_open_key = "MIICeQIBADANBgkqhkiG9w0BAQEFAASCAmMwggJfAgEAAoGBAOv7bRzt6HNl3Tmb8lhDmYG2WkK7b5S2AdaAVeaKAhyoSYK0oEE2HpMZcVROo13dExRaxM9hb+UYrR8O25a5ytZfGbLbGAgFDKYvlQi/yeYkKHYrDG90m8cM5C50OiC3SaEFEc8miLZO7nDw8jEmyC0xtkLPkZCmbv+lFY1CLRYbAgMBAAECgYEAoEp0X0YqstfqYQtQniusxbL7tIBk1nqa3PznXGU58gVNiX7vq9v7AKgzlrSju0pDf3v4W3Uv8EnGrmYFOmiRIaYPK3tIh2woqEjO5xovf4M+bg3Qo7ym9zenT9Fb+jm4bPba35zvkKEQcS/qlyn/9iS2a+ahp5VAbq7BoaadcgECQQD7rr2ezh6sUu9Ka0rjLRZ5+5rrsY7QiAkJfMBt9LjPso1AU+6/fXYiyF4fuvKwfBhckHMyuRn60qXMGcqKWJlBAkEA8Ae8v8YK/veoq8CYecbftH4MqAyLIahjXdZOnyCC8kVyf7XzCTg2ZH/0xff31vALslFl6HKGUZO5qNwDoYucWwJBALf/P9FhjzscRqR5W/5JcC0trEyzOl1plnHBKk04pAPz3SAyPFDyP/Od2HIKEnLDxmuljxJ+EGg2p89W66PIsgECQQCWl3QfKUQq1Px4zTucY15kohSUtlHwCvJUpCjtgvtEvrdoUqIpLaBKi1Dph3px2masOI9kN733nmQEAg0xJCMzAkEA8isd0a48JzDwmJD39I8SKVJQsAwtIwesZHSFcv+t/8PelgzajTmQLsmfrM/f5hu9D0Em85i26Aq4yNtyPb8pdw==";
    private $platpublicKey = "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQChsjpm0UJX1cI7JLWOcTfH//h+VFVti8JzItFsVywtkJ2evlW4EwjHnKk7rgneMhQLsHr5GE55lNvEJTNOwxhq5MrJtvhuP4Y1L1dMCBXw0EVgPEhJzV/2140VfhkhKwm8Lp3ujGVNivgnRwNtlNBm5+lKgrMGFRU7UkdIOXUrtwIDAQAB";
    private $_config = [
        '3des_key' => 'CLOUD',
        'app_code' => '9eolzBkUVXoLdZJF',
        'public_key' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAuh++YMB5KixQD4T3KpXh7+m/T0jf4NEk2r2zVCPmUlBf3f2cvxxJ1HJM238E013rDaRH0gqq3f5+R3SlFJY/NA59Kql7xysJ5zGWbI0yQbJc0BBLL/YBoRnszqF3jJr4wYLzUu6vVVa1D3Uyzu0QpmFhCAO36OQppt62Yat2KPqeGedYodxmjL8CPPj+93F0pWEZRDkROYzoTDlXWIl23ImdXJvZuKPOsOfwCcpgnJAUVMY0rV6/K0QQknNrzq18uH3CxY4MJp8qS9J0bA6JDYtNt34YtV45BcNivEufBF2i1F5KZr6DiZcUwhbLU4WFBqL+08R8otVSpB5h8GpRYwIDAQAB',
    ];

    private $_config_second = [
        '3des_key' => 'CLOUD',
        'app_code' => 'z3DMtHzAUjkD2kAV',
        'public_key' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAqJz8yAH+GEsZAYl6JeQlSWif10mkpw351INQileXWMXv8A7vgfN4ZkFXAOLiX4jnEAGGlxZYTBtNxJGJ5U9kh4uEJOd571vPXWqMSqJyTUFQreEyfEdsRaLGoSw2ytDOvKqdtO4oa79fWPybLS/T4MeTpxOZ1xGbgiQTtEEXHqbMgj/E1xth957UyCVFxEQnd8beiyvPJPtb6YHHWP3lvY03Wo2A5gAj1jxmB3gBPnMOXT1OPAKu2DlRWx3rn8MlroEKVq2CJHqnGXARHiP9CYDVQl8c0psAiAz+EZsKXUchngCqohwrNGdSA6TzubBtE9M9EuOWXHMXrPYx4P73hQIDAQAB',
    ];


    private $che_config = [
//        '3des_key' => 'CLOUD',
//        'app_code' => '9eolzBkUVXoLdZJF',
        'public_key' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA+gTHbNy/Ect8LzGo9wInxkXkha/PkFSQsdodTCikNRpsTeCreSs5peRhe4aj1YxMDT4ZRKlCbFyr1LVt+68Fae2QXaPzVbtDQc4K++ti1fy0nVTqk2goswhhG12PgS3AEVevgGpUIT6cbQLaLSX4ILifSlELE3Pz+7UKUfp5NKIOSEXo+A6mqG/lVpFUEscUWK+NVeXsvSu84Y2oX2aZ4r3Ig6HheLCJVRvMDh+EuNA+UsFJrGov6RZCSmjNbr9Jw4bw9Tdy9BCcW9BiKoLdeWhJAPovN2Gm36LiTpXny3SRYQAkSIjtx63peHr7KRyXdYvWf+k6fHrM3TdPS2DjnwIDAQAB',
    ];

    private $_config_Yiyuan = [
        '3des_key' => 'IlSumIVffc14iuK08xCbiC8z',
    ];

    private $open_shop_config = [
        'public_key' => 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQChOInloz1AiSjZh+xaMCL1oqqaUflnPFaE7NN1jtH/0lBU8NxvWeY0UXl7mmABZkWo4aqCuen8STUn6jFmLgyz2AvuvLIhusZBdHUpy71G3Qi91TpEts16AYWnu1yQM5/AJ//8q9J9YAGUEbszYKiZVZgYqlZF9Z1UkWPra5cKEQIDAQAB',
    ];


    private $lacara_config = [
        'public_key' => 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCb9fAA1B/pczvbXJIlXm5fpZI5oobF27S9sBGvzNXPJdTQ7JnBwDqRC3eyiFEV81wCTddZkhZVyiHrtwceTxSPLqi6dYPwomz1Mw0OCq9pes6+IIVEl8tB98EP2oi1J7nqCUcB8Qt3X8100KqbCDkjF/ZFu7sNwehUR5vq7hZhpQIDAQAB',
        'private_key' => 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCb9fAA1B/pczvbXJIlXm5fpZI5oobF27S9sBGvzNXPJdTQ7JnBwDqRC3eyiFEV81wCTddZkhZVyiHrtwceTxSPLqi6dYPwomz1Mw0OCq9pes6+IIVEl8tB98EP2oi1J7nqCUcB8Qt3X8100KqbCDkjF/ZFu7sNwehUR5vq7hZhpQIDAQAB',
    ];

    private $lacara_config_saas = [
        'private_key' => 'MIICdQIBADANBgkqhkiG9w0BAQEFAASCAl8wggJbAgEAAoGBAJqBivPFdKdQ/6mUNB3GGv1xtKip62SYafg0/axjpVdBYhNeWhpPB2ma6dng2aEmVYkG0vVDV6EqUtU08IuHJdLZfnkxnlkKJXl5L5TzcPXNxhwxrOIOc4ZsMzE/nyzmHIOEvz44meRQuOXnm5i++b+wsmtsO+jYdqWZ7hQ56YH7AgMBAAECgYAFNc0bv1LZuY+FhmvjfSS32ze+YEyBzen05sSPJaUTti66fHoJXRTg6MpuAHkWSBamUkaW4rh3xNeaPPjHm70Yu3ZhJ0N1cbbn6zRPXBJXtb8Dis+Q9VEIaQKbvSoL7K16xOukmA3WHy3iOZANSyuG+UnAbYs5j6+KcO7OnbeooQJBAPFoUDuSrrKD2qiv01BDhe3HOryiowSs/g03BsSsQ9tPyq19BjZj0faIogweVzLBblfYV/MTMOwx1l0jdMgqYakCQQCj2HadAwLwCEtmIlOMRrb9Gkz5beSVPpJT+nUbD4MFikutC9TjHfULL97pW5BoNySKHUtjbAH0BJ7+jucz25UDAkB+ccvsmDUG7gde6dF+Lg/9bqg2W92VOmNLWrIh27UjL1USr/TMElbMkd6HCHFV9Xkta/UNLdUnMid823B007YZAkB9yOvexHYX4rZH1aiAc7V+ABgCEZy/+waJlCkdOj5jHXXVhtTL+66pBPpD+riVWWgi5DSBQmUJeha55OmYhUYTAkA04NRxKsZxS864KA85mM8UZ1NwO0RwAD+ebYy1nnupq661ZD7TMA66ody3DOnNzBlko/xyf77GSmqDQsNbgtOy',
        'public_key' => 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCagYrzxXSnUP+plDQdxhr9cbSoqetkmGn4NP2sY6VXQWITXloaTwdpmunZ4NmhJlWJBtL1Q1ehKlLVNPCLhyXS2X55MZ5ZCiV5eS+U83D1zcYcMaziDnOGbDMxP58s5hyDhL8+OJnkULjl55uYvvm/sLJrbDvo2Halme4UOemB+wIDAQAB',
    ];


    private $jin_config = [
        'private_key' => 'MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQCVX/vAq91rURp6WzONPqZCJ3tnYa/cmEamx5ZkadQXBH52h/nZBMIri1NW2ZZnrTGmpueL8vlsAuFSMywhB4KlKP9R8a68Tz1qShABOIeGDOFtiAcqxnm+mos9/jMc4La7SB2z5Ge+vbliomqHTAh3+q/bbL+2R/iv9vV9w7cDokXtIli0h9nCg5D7DSosmYuxCeWCUjeSouiJnRM1/r8H5a2NONrZxzUsSAgNEY3dSt2VvHh9Ktzj4sadFVKUqGnISJazpyXRgZzgtFM2cbptkxmzr0sLVuu2O3Zi4KOILDcSfGwTpoRdErx3Cmblr+44XDeXukwc07GhhdGxvQUhAgMBAAECggEBAIGXURlZwXHuXfNTFklu1dzE1hndtS3DamAc/cvFyHvjqTd6RndR2obejAHoKcVui4nSeUWAGYXshcDDpoBNPLm+9KsJ6xdyA40oDfSRL3pLyHM3NUiWAl8rQqwY0g02ozGdoi9EdAEWJjR9RcB1ZU95zIGoOjaRAB7hOR/P4QIjvTzOAjMdO3twCFz8lN+Bt0UgNf0+uNAOzMI4K+iTsa1C9f+EUFSoR70pp1ZTjV+W6ktx4sGkYnQyj68oG5uW4PZAhh9h5NU7CcMcXaR4b1nof5X0mgI3GSPKG+8NdjtaXQi6fWV9uPjis4ZXlSV7y1I57WfVHYbrRGoqGdQ0aMECgYEA0XdZ8wRyKhGwJpHnsp1YHs18/MlPnjGiG7cyFInKewFvLq9tipDASwiH6QDpC2uM1IfS+thSdLuxIu9wus1GodMkJ5/X8+XNzj3YiJyC/OmbsltjFBEoU0eYOMk95tgbA+QRePgB5xhuQmj4LEF9jXQT29EmRzirmGpVY9w+HRkCgYEAto8nRj3c3JwA/JJSerl2zcQRDZnPGDGI5hFIUf9c8ePxk00aq9lFiK9eEnMT0mGoc2b/ieuAuENnD/X0VEKmXZSTEp5UVWsFVHR7Y5Rs9wCOcpg8uep+pzk1p6pVcgloeHmJF+4BQZSb2RyvmDZpeewXxNfaHy1D2b3W3o7KoUkCgYEAg1iKz8ce62BSC618E1V0t0P1NvHo+fJ3i1eRkK1iiUU5+ZVJZBUmbyZ3StUmTOHw2igdVOwmsEotZhGsp4Ym3zxttGcX3DlilwvS5r71qC+4UNvbQe8MUURYoGsYZNNoBUWS6z7guo9oPD5kOCQM3ZFHDpSUox5XA2jSCJ9HV6kCgYAWQcGyCJzCsKpWIKi5mZ7oWz0RAW2EL5XXJshAZve37ehn4wCbbvPRREAd07XY8lsNJsOE1xdsX5tTENNm6nFJ+3Eq1e7GMzQFJeZdL51RR9oWEoVkzTf/vzPRayzbqFX6SibyqeuxSSLvB1ZJImkdmjETqJVJM8WP6Fsn6xS9MQKBgF4vW3ToPANxiVhijd/9WWaGyc8dyZD5MUjPRpKGHcnAGUKKBfS3iTyk2grRbtf8/45XUImOc6IKyR+IlEG5Lv/NlsDU1/jxMuyLnXXos75YxpW6TCHJe/ymKvH1o97HgEYLiHLWSUoyj1GcU6K75Z3Pv+NoMRK6HTfBpcrCXfxs',
    ];

    /**
     * 　　　　 * UTF-8编码 GBK编码相互转换/（支持数组）
     * 　　　　* @param array $str 字符串，支持数组传递
     * 　　　　* @return array
     */
    public function array_iconv($str)
    {
        if (is_array($str)) {
            foreach ($str as $k => $v) {
                $str[$k] = $this->array_iconv($v);
            }
            return $str;
        } else {
            if (is_string($str)) {
                return iconv('GBK//IGNORE', 'UTF-8', $str);
            } else {
                return $str;
            }
        }
    }

    /**
     * @param $a
     * ���볩������ǩ��
     */
    static public function sign($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);

        $sign_wait = "";
        foreach ($data as $k => $val) {
            if ($k == "sign") unset($data[$k]);
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $value;
        }
        $key = "16D0462C164CB0E3AD6EF2B0B9514092";//正式
        $data_key = iconv("UTF-8", "GBK//IGNORE", $key . $sign_wait);
//        $data_key = mb_convert_encoding($key.$sign_wait, "GBK", "UTF-8");
        return md5($data_key);


    }


    /**
     * 将含有GBK的中文数组转为utf-8
     *
     * @param array $arr 数组
     * @param string $in_charset 原字符串编码
     * @param string $out_charset 输出的字符串编码
     * @return array
     */
    static public function array_ic($arr, $in_charset = "gbk", $out_charset = "utf-8")
    {
        $ret = eval('return ' . iconv($in_charset, $out_charset, var_export($arr, true) . ';'));
        return $ret;
        // 这里转码之后可以输出json
        // return json_encode($ret);
    }

    /**
     * 获取电银签名
     * @param $data
     * @return string
     */
    static public function getElectricSilversign($data)
    {
        $keys = "d6ab2b50daed4633";
        $data_key = md5(strtoupper(md5($keys)) . $data);
        return strtoupper($data_key);
    }


    /**
     * 乐刷加密
     * @param $data
     * @return string
     */
    public function signbrush($data, $filed)
    {
        $key = $this->sign_key[$filed];
        $data_key = "data=" . $data . "&key=" . $key;
        return base64_encode(md5($data_key));

    }

    /**
     * RSA 私钥解密(密钥传递)
     * @param $str
     * @param $pub_key
     * @return false|mixed
     */
    public function encryptedByPrivateKeys($data_content, $key, $withBase64 = true)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($key, 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";

        $privateKey = openssl_pkey_get_private($privateKey);
        $decryptData = '';
        $result = '';
        $data_content = base64_decode($data_content, true);
        foreach (str_split($data_content, 128) as $chunk) {
            openssl_private_decrypt($chunk, $decryptData, $privateKey);
            $result .= $decryptData;
        }
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }


    /**
     * RSA 私钥解密(密钥传递) 64位
     * @param $str
     * @param $pub_key
     * @return false|mixed
     */
    public function encryptedByPrivateKeysBy64($data_content, $key, $withBase64 = true)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($key, 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";

        $privateKey = openssl_pkey_get_private($privateKey);
        $decryptData = '';
        $result = '';
        $data_content = base64_decode($data_content, true);
        foreach (str_split($data_content, 64) as $chunk) {
            openssl_private_decrypt($chunk, $decryptData, $privateKey);
            $result .= $decryptData;
        }
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }


    /**
     * RSA 私钥解密(密钥)
     * @param $str
     * @param $pub_key
     * @return false|mixed
     */
    public function decryptByPrivateKeys($data_content, $withBase64 = true)
    {
        $privateKey = $this->collect_key;
        $privateKey = openssl_pkey_get_private($privateKey);
        $decryptData = '';
        $result = '';
        $data_content = base64_decode($data_content, true);
        foreach (str_split($data_content, 128) as $chunk) {
            openssl_private_decrypt($chunk, $decryptData, $privateKey);
            $result .= $decryptData;
        }
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }


    /**
     * 私钥解密
     * @param string $encrypted
     * @return null
     */
    public function privDecrypt($encrypted = '')
    {

        if (!is_string($encrypted)) {
            return null;
        }
        return (openssl_private_decrypt(base64_decode($encrypted), $decrypted, $this->collect_key)) ? $decrypted : null;
    }

    /**
     * RSA分段解密
     * @param string $data
     * @param string $private_key
     * @return false|string
     */
    public function decryptRsa(string $data, string $private_key)
    {
        //处理特殊符号 '-' => '+'、'_' => '/'
        $data = strtr($data, '-_', '+/');
        //base64解码
        $eb64_cry = base64_decode($data);
        //拼接成和pem文件一样的格式
        $priKey = str_replace(PHP_EOL, '', $private_key);
        $priKey = strtr($priKey, '-_', '+/');
        $priKey = str_pad($priKey, ceil(strlen($priKey) / 4) * 4, '=');
        $chunk_size = ceil(strlen($priKey) / 1024) * 128;
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($priKey, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        //从证书中提取私钥
        $private_key = openssl_pkey_get_private($privateKey);
        if (!$private_key) {
            return false;
        }
        //解密
        $out = ""; //输出数据
        while (strlen($eb64_cry) / $chunk_size > 0) {
            $_eb64_cry = substr($eb64_cry, 0, $chunk_size);
            $return_de = openssl_private_decrypt($_eb64_cry, $decrypted, $private_key);
            if (!$return_de) {
                return false;
            }
            $out .= $decrypted;
            $eb64_cry = substr($eb64_cry, $chunk_size);
        }
        //释放资源
        //openssl_free_key($private_key);
        return $out;
    }


    public function decryptRsaGlittering(string $data, string $private_key)
    {
        $private_key = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($private_key, 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";
        $data = base64_decode($data);
        $private_data_array = str_split($data, 64);
        $result_data = '';
        foreach ($private_data_array as $private_data_piece) {
            openssl_private_decrypt($private_data_piece, $decrypt_data, $private_key);
            $result_data .= $decrypt_data;
        }

//        try {
//            $post = \Json::decodeAsArray($result_data);
//        } catch (\Exception $e) {
//            return null;
//        }
        return $result_data;
    }


    /**
     * RSA分段解密(公用)
     * @param $content
     * @param $rsaPrivateKey
     * @param $choicePath
     * @param $withBase64
     * @return false|string
     */
    public static function superLongPrivateKeyDecryptPublic($content, $rsaPrivateKey, $choicePath = false, $withBase64 = true)
    {
        if ($choicePath) {
            $priKeyId = openssl_pkey_get_private($rsaPrivateKey);//绝对路径
        } else {
            $priKeyId = $rsaPrivateKey;//私钥
        }

        if ($withBase64) {
            $data = base64_decode($content);
        }

        $RSA_DECRYPT_BLOCK_SIZE = 128;

        $result = '';
        $data = str_split($data, $RSA_DECRYPT_BLOCK_SIZE);
        foreach ($data as $block) {
            openssl_private_decrypt($block, $dataDecrypt, $priKeyId, OPENSSL_PKCS1_PADDING);
            $result .= $dataDecrypt;
        }

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }


    /**
     * 云POS获取签名
     * @param $data
     * @param $key
     * @return string
     */
    public function yunSign($data, $key)
    {
        //1.申请代扣
        $sign_wait = $this->cloudSign($data);
        $sign = strtoupper(md5($sign_wait . "&key=" . $key));
        return $sign;
    }

    /**
     *云POS数据验签（数据整合）
     */
    protected function cloudSign($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);
        $sign_wait = "";
        unset($data['sign']);
        foreach ($data as $k => $val) {
//            if ($k !== "flow_time"){
//                $data[$k] = urlencode($val);
//            }
            if ($k == "sign") unset($data[$k]);
            if ($val == "") {
                unset($data[$k]);
            }
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . "&" . $key . "=" . $value;
        }
        $sign_wait = substr($sign_wait, 1);
        return $sign_wait;

    }


    /**
     * 乐Epay签名
     * @param $data
     * @return string
     */
    static public function sign_epay($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);
        $sign_wait = "";
        unset($data['sign']);

        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $key . '=' . $value . '&';
        }
        $newstr = rtrim($sign_wait, "&");
        return $newstr;
    }


    /**
     * 校验签名
     * @param string $pubKey 公钥
     * @param string $sign 签名
     * @param string $toSign 待签名字符串
     * @return   bool
     */
    public function checkSign($sign, $toSign)
    {
        $str = chunk_split($this->public_key, 64, PHP_EOL);//在每一个64字符后加一个\n
        $publicKey = "-----BEGIN PUBLIC KEY-----" . PHP_EOL . $str . "-----END PUBLIC KEY-----";
        $publicKeyId = openssl_pkey_get_public($publicKey);
        $result = openssl_verify($toSign, base64_decode($sign), $publicKeyId);
        openssl_free_key($publicKeyId);
        return $result === 1 ? true : false;
    }


    /**
     * RSA分段解密
     * @param $content
     * @param bool $withBase64
     * @return bool|string
     */
    public function superLongPrivateKeyDecrypt($content, $withBase64 = true)
    {

        $priKeyId = $this->private_key;//��钥

        if ($withBase64) {
            $data = base64_decode($content, true);
        }

        $RSA_DECRYPT_BLOCK_SIZE = 64;

        $result = '';
        $data = str_split($data, $RSA_DECRYPT_BLOCK_SIZE);
        foreach ($data as $block) {
            openssl_private_decrypt($block, $dataDecrypt, $priKeyId, OPENSSL_PKCS1_PADDING);
            $result .= $dataDecrypt;
        }

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    /**
     * @param $text
     * @return false|string
     */
    private function pkcs5_unpad($text)
    {
        @$pad = ord($text[strlen($text) - 1]);
        if ($pad > strlen($text)) {
            return false;
        }
        return substr($text, 0, -1 * $pad);
    }

//    function pkcs5_unpad($text) {
//        $byte_len = strlen($text);
//        $pad = @ord($text{$byte_len-1});
//        if($pad > $byte_len) {
//            return false;
//        }
//        // int strspn ( string $subject , string $mask [, int $start [, int $length ]] )
//        // 计算字符串 $subject 中全部字符都存在于指定字符集合 $mask 中的第一段子串的长度
//        if(strspn($text, chr($pad), $byte_len - $pad) != $pad) {
//            return false;
//        }
//        return substr($text, 0, -1 * $pad);
//    }

    /**
     * @param $key
     * @param $value
     * @return false|string
     */
    public function decrypt($key, $value)
    {
        $ret = openssl_decrypt($value, 'des-ede3', $key, OPENSSL_RAW_DATA);
        return $ret;
    }

    /**
     * 元宇客
     * @param $data
     * @param $des_key
     * @return string|null
     */
    public function decryptWon($data, $des_key)
    {
        $ret = openssl_decrypt($data, 'DES-EDE3', $des_key, 0);
        if (false === $ret) {
            return null;
        }
        return $ret;
    }

    function des_decrypt($str, $key)
    {
        $str = mcrypt_decrypt(MCRYPT_DES, $key, $str, MCRYPT_MODE_ECB);

        $len = strlen($str);

        $block = mcrypt_get_block_size('des', 'ecb');

        $pad = ord($str[$len - 1]);

        return substr($str, 0, $len - $pad);

    }



    /**
     * RSA私钥解密
     * @param string $ciphertext
     * @param string $privateKey
     * @return string|null
     */
    public static function decryptTest(string $ciphertext, string $privateKey): ?string
    {

            // 读取私钥文件
            
            if (!$privateKey) {
                throw new \Exception('无法加载私钥');
            }
            
            // Base64解码加密数据
            $encryptedBinary = base64_decode($ciphertext);
            
            // 设置解密选项，使用 SHA-256 哈希算法
            $options = [
                'pad_method' => OPENSSL_PKCS1_OAEP_PADDING,
                'digest_alg' => 'sha256',
                'mgf1_md' => 'sha256'
            ];
            
            // 使用私钥解密
            $decrypted = '';
            $result = openssl_private_decrypt(
                $encryptedBinary,
                $decrypted,
                $privateKey,
                OPENSSL_PKCS1_OAEP_PADDING,
                $options
            );
            
            if (!$result) {
                throw new \Exception('解密失败: ' . openssl_error_string());
            }
            
            return $decrypted;
    }


    /**
     * @param $key
     * @param $value
     * @return false|string
     */
    public function chineseFirDecrypt($value)
    {
        header("Content-type:text/html;charset=UTF-8");
        // DES 测试结果
        $method = 'DES-ECB';//加密方法
        $passwd = 'AFFC9F3E0C9773C570CFF4119526BBA3';//密钥
        $options = 3;//数据格式选项（可选）
        $iv = '';//加密初始化向量（可选）

//// 解密
        $acctDataDecrypt = openssl_decrypt(hex2bin($value), $method, hex2bin($passwd), $options);
// 解密转码
        return iconv("gbk", "utf-8", $acctDataDecrypt);
    }


    /**
     * 验证 sha256WithRSA 签名
     * @param $content 待签名字符串
     * @param $sign 签名
     * @return bool
     */
    function verify($content, $sign)
    {
        $publicKey = "-----BEGIN PUBLIC KEY-----\n" .
            wordwrap($this->public_keys, 64, "\n", true) .
            "\n-----END PUBLIC KEY-----";

        $key = openssl_get_publickey($publicKey);
        $ok = openssl_verify($content, base64_decode($sign), $key, 'SHA256');
        openssl_free_key($key);
        return $ok === 1 ? true : false;
    }


    /**
     * RSA 私钥解密
     * @param $str
     * @param $pub_key
     * @return false|mixed
     */
    public function encryptedByPrivateKey($data_content, $withBase64 = true)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($this->private_keys, 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";

        $privateKey = openssl_pkey_get_private($privateKey);
        $decryptData = '';
        $result = '';
        $data_content = base64_decode($data_content, true);
        foreach (str_split($data_content, 128) as $chunk) {
            openssl_private_decrypt($chunk, $decryptData, $privateKey);
            $result .= $decryptData;
        }

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }


    private $jin_publicKey = "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCDE8NmlHcvck88n2J7Fro3uRrDyd8BFieRC1rRmcGfQjgYGQtBsWbwKstm7szQsMhDeX5Wt7QnJiFADlRGMFPz3WjKfbiip2Wne1Kh+pnDDuppoS8geDDKxXgQi15asej5ke0CLX9LeQ1j64N313gB/712jNRdOT2sB31gC/P2PwIDAQAB";

    /**
     * 平台公钥加密
     * @param $content
     * @param $publicKey
     * @return string
     */
    public function encrypt($content)
    {


        $platpublicKey = "-----BEGIN PUBLIC KEY-----\n" .
            wordwrap($this->jin_publicKey, 64, "\n", true) .
            "\n-----END PUBLIC KEY-----";

        openssl_public_encrypt($content, $encrypted, $platpublicKey, OPENSSL_PKCS1_PADDING);

        return base64_encode($encrypted);

    }

    /**
     * AES-128-ECB解密
     * @param $sStr
     * @param $sKey
     * @return false|string
     */
    public static function decryptBestPay($sStr, $sKey)
    {
        $sKey = self::_sha1prng($sKey);
        $iv = '';
        $decrypted = openssl_decrypt(base64_decode($sStr), 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA, $iv);
        return $decrypted;
    }

    /**
     * AES-128-ECB解密
     * @param $sStr
     * @param $sKey
     * @param $hexInput
     * @return false|string
     */
    public static function decrypt_pkcs5($sStr, $sKey, $hexInput = true)
    {
        if ($hexInput) {
            $sStr = hex2bin($sStr);
        } else {
            $sStr = base64_decode($sStr);
        }

        $decrypted = openssl_decrypt($sStr, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
        return $decrypted;
    }

        /**
     * AES-128-ECB解密
     * @param $sStr
     * @param $sKey
     * @param $hexInput
     * @return false|string
     */
    public static function decrypt_aes_pkcs5($sStr, $sKey, $hexInput = true)
    {

        $sStr = base64_decode($sStr);
        $decrypted = openssl_decrypt($sStr, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
        return $decrypted;
    }
    
    /**
     * AES-128-ECB解密 (PKCS7填充)
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @param $hexInput 是否为十六进制输入
     * @return false|string
     */
    public static function decrypt_aes_pkcs7($sStr, $sKey, $hexInput = true)
    {
        if ($hexInput) {
            $sStr = hex2bin($sStr);
        } else {
            $sStr = base64_decode($sStr);
        }

        $decrypted = openssl_decrypt($sStr, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
        return $decrypted;
    }
    
    /**
     * AES-128-CBC解密 (PKCS7填充)
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @param $iv 初始化向量
     * @param $hexInput 是否为十六进制输入
     * @return false|string
     */
    public static function decrypt_aes_cbc_pkcs7($sStr, $sKey, $iv = '', $hexInput = true)
    {
        if ($hexInput) {
            $sStr = hex2bin($sStr);
        } else {
            $sStr = base64_decode($sStr);
        }

        $decrypted = openssl_decrypt($sStr, 'AES-128-CBC', $sKey, OPENSSL_RAW_DATA, $iv);
        return $decrypted;
    }
    
    /**
     * AES-256-ECB解密 (PKCS7填充)
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @param $hexInput 是否为十六进制输入
     * @return false|string
     */
    public static function decrypt_aes256_pkcs7($sStr, $sKey, $hexInput = true)
    {
        if ($hexInput) {
            $sStr = hex2bin($sStr);
        } else {
            $sStr = base64_decode($sStr);
        }

        $decrypted = openssl_decrypt($sStr, 'AES-256-ECB', $sKey, OPENSSL_RAW_DATA);
        return $decrypted;
    }
    
    /**
     * AES-256-CBC解密 (PKCS7填充)
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @param $iv 初始化向量
     * @param $hexInput 是否为十六进制输入
     * @return false|string
     */
    public static function decrypt_aes256_cbc_pkcs7($sStr, $sKey, $iv = '', $hexInput = true)
    {
        if ($hexInput) {
            $sStr = hex2bin($sStr);
        } else {
            $sStr = base64_decode($sStr);
        }

        $decrypted = openssl_decrypt($sStr, 'AES-256-CBC', $sKey, OPENSSL_RAW_DATA, $iv);
        return $decrypted;
    }
    
    /**
     * 通用AES解密方法 - 自动尝试多种解密方式
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @param $inputType 输入类型: 'base64', 'hex', 'raw'
     * @return false|string
     */
    public static function decrypt_aes_auto($sStr, $sKey, $inputType = 'base64')
    {
        // 根据输入类型预处理数据
        switch ($inputType) {
            case 'hex':
                $sStr = hex2bin($sStr);
                break;
            case 'base64':
                $sStr = base64_decode($sStr);
                break;
            case 'raw':
                // 直接使用原始数据
                break;
        }
        
        // 尝试不同的解密方式
        $methods = [
            'AES-128-ECB',
            'AES-256-ECB', 
            'AES-128-CBC',
            'AES-256-CBC'
        ];
        
        $options = [
            OPENSSL_RAW_DATA,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING
        ];
        
        foreach ($methods as $method) {
            foreach ($options as $option) {
                $decrypted = openssl_decrypt($sStr, $method, $sKey, $option);
                if ($decrypted !== false && !empty($decrypted)) {
                    // 检查解密结果是否有效（包含可打印字符）
                    if (preg_match('/^[\x20-\x7E\x80-\xFF]*$/', $decrypted)) {
                        return $decrypted;
                    }
                }
            }
        }
        
        return false;
    }
    
    /**
     * 深度解密测试 - 尝试所有可能的组合
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @return array
     */
    public static function deep_decrypt_test($sStr, $sKey)
    {
        $results = [];
        
        // 尝试不同的输入格式
        $inputFormats = [
            'base64' => base64_decode($sStr),
            'hex' => hex2bin($sStr),
            'raw' => $sStr
        ];
        
        // 尝试不同的密钥长度
        $keys = [
            'original' => $sKey,
            '16bit' => substr($sKey, 0, 16),
            '32bit' => str_pad($sKey, 32, '0'),
            '24bit' => str_pad($sKey, 24, '0')
        ];
        
        // 尝试不同的加密方法
        $methods = [
            'AES-128-ECB',
            'AES-256-ECB',
            'AES-128-CBC',
            'AES-256-CBC',
            'DES-ECB',
            'DES-CBC',
            'DES-EDE3',
            'BF-ECB',
            'BF-CBC'
        ];
        
        // 尝试不同的选项
        $options = [
            OPENSSL_RAW_DATA,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
            0,
            OPENSSL_ZERO_PADDING
        ];
        
        foreach ($inputFormats as $formatName => $inputData) {
            if ($inputData === false) continue;
            
            foreach ($keys as $keyName => $key) {
                foreach ($methods as $method) {
                    foreach ($options as $option) {
                        try {
                            $decrypted = openssl_decrypt($inputData, $method, $key, $option);
                            if ($decrypted !== false && !empty($decrypted)) {
                                // 检查是否为有效的文本
                                if (preg_match('/^[\x20-\x7E\x80-\xFF]*$/', $decrypted) && 
                                    strlen($decrypted) > 10) { // 至少10个字符
                                    
                                    $results[] = [
                                        'format' => $formatName,
                                        'key' => $keyName,
                                        'method' => $method,
                                        'option' => $option,
                                        'result' => $decrypted,
                                        'length' => strlen($decrypted)
                                    ];
                                }
                            }
                        } catch (\Exception $e) {
                            // 忽略错误，继续尝试
                        }
                    }
                }
            }
        }
        
        return $results;
    }
    
    /**
     * URL安全Base64解码
     * @param $data
     * @return string
     */
    public static function urlSafeBase64Decode($data)
    {
        // 将URL安全的Base64转换为标准Base64
        $data = strtr($data, '-_', '+/');
        // 添加填充
        $data = str_pad($data, strlen($data) % 4, '=', STR_PAD_RIGHT);
        return base64_decode($data);
    }
    
    /**
     * 智能解密方法 - 自动处理各种编码格式
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @return false|string
     */
    public static function smart_decrypt($sStr, $sKey)
    {
        // 1. 尝试URL安全Base64解码
        $urlSafeDecoded = self::urlSafeBase64Decode($sStr);
        if ($urlSafeDecoded !== false) {
            $result = openssl_decrypt($urlSafeDecoded, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
            if ($result !== false && !empty($result)) {
                return $result;
            }
        }
        
        // 2. 尝试标准Base64解码
        $base64Decoded = base64_decode($sStr);
        if ($base64Decoded !== false) {
            $result = openssl_decrypt($base64Decoded, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
            if ($result !== false && !empty($result)) {
                return $result;
            }
        }
        
        // 3. 尝试十六进制解码
        $hexDecoded = hex2bin($sStr);
        if ($hexDecoded !== false) {
            $result = openssl_decrypt($hexDecoded, 'AES-128-ECB', $sKey, OPENSSL_RAW_DATA);
            if ($result !== false && !empty($result)) {
                return $result;
            }
        }
        
        return false;
    }
    
    /**
     * 修复URL编码的Base64数据
     * @param $data
     * @return string
     */
    public static function fixUrlEncodedBase64($data)
    {
        // 将URL编码的Base64字符转换回标准Base64
        $data = str_replace('+', '%2B', $data);
        $data = str_replace('/', '%2F', $data);
        $data = str_replace('=', '%3D', $data);
        return urldecode($data);
    }
    
    /**
     * 通用解密方法 - 处理各种编码问题
     * @param $sStr 加密字符串
     * @param $sKey 密钥
     * @return false|string
     */
    public static function universal_decrypt($sStr, $sKey)
    {
        // 1. 修复URL编码问题
        $fixedData = self::fixUrlEncodedBase64($sStr);
        
        // 2. 尝试标准Base64解码
        $base64Decoded = base64_decode($fixedData);
        if ($base64Decoded !== false) {
            // 尝试不同的解密方式
            $methods = ['AES-128-ECB', 'AES-256-ECB', 'DES-EDE3', 'DES-ECB'];
            $keys = [
                $sKey,
                substr($sKey, 0, 16),
                str_pad($sKey, 32, '0'),
                md5($sKey),
                substr(sha1($sKey), 0, 16)
            ];
            
            foreach ($methods as $method) {
                foreach ($keys as $key) {
                    $result = openssl_decrypt($base64Decoded, $method, $key, OPENSSL_RAW_DATA);
                    if ($result !== false && !empty($result) && strlen($result) > 10) {
                        // 检查是否为有效的文本
                        if (preg_match('/^[\x20-\x7E\x80-\xFF]*$/', $result)) {
                            return $result;
                        }
                    }
                }
            }
        }
        
        return false;
    }
    
    


    /**
     * AES-256-ECB 解密
     * @param $text
     * @return string
     */
    function decrypt_ecb($text)
    {
        $key = 'cnzx6d4qAvg13GsQ';
        $decodeText = base64_decode($text);
        $data = openssl_decrypt($decodeText, 'AES-256-ECB', $key, 1);
        return $data;
    }

    /**
     * SHA1PRNG算法
     * @param  [type] $key [description]
     * @return [type]      [description]
     */
    private static function _sha1prng($key)
    {
        return substr(openssl_digest(openssl_digest($key, 'sha1', true), 'sha1', true), 0, 16);
    }



//    /**
//     * 签名并返回Body
//     * @return string
//     * @throws Exception
//     */
//    public function getSignData() {
//        $params = $this->_param;
//        $params['date_time'] = date('Y-m-d H:i:s'); # 请求时间
//        $params['nonce_str'] = get_random_string(16); # 随机字符串
//        $params['extension'] = $this->_ext;
//        $params['sign'] = $this->getSign($params); # 签名
//        return $this->rsaEncrypt($params);
//    }

//    /**
//     * 验签
//     * @param array $data
//     * @return bool
//     */
//    private function checkSign($data = []) {
//        if(empty($data['sign'])) return false;
//        return $data['sign'] === $this->getSign($data);
//    }

    public function getSignAllTime($content)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->private_keys, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";

        $key = openssl_get_privatekey($privateKey);
        openssl_sign($content, $signature, $key, "SHA256");
        openssl_free_key($key);
        $sign = base64_encode($signature);
        return $sign;
    }

//    /**
//     * 构造签名
//     * @param string $dataString 被签名数据
//     * @return string
//     */
//    public function rsaSign($dataString)
//    {
//        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
//            wordwrap($this->private_open_key, 64, "\n", true) .
//            "\n-----END RSA PRIVATE KEY-----";
//        $signature = false;
//        openssl_sign($dataString, $signature, $privateKey);
//        return base64_encode($signature);
//    }

    function rsaSign($data)
    {
        $priKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->private_open_key, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        $res = openssl_get_privatekey($priKey);
        openssl_sign($data, $sign, $res, OPENSSL_ALGO_MD5);
        openssl_free_key($res);
        //base64编码
        $sign = base64_encode($sign);
        return $sign;
    }


    /**
     * 数据签名 SHA256
     * @param array $data
     * @return string
     */
    private function getSign($data = [])
    {
        unset($data['sign']);
        $data['app_code'] = $this->_config['app_code'];
        ksort($data);
        $signStr = '';
        foreach ($data as $key => $val) {
            if (is_array($val) && !empty($val)) {
                $signStr .= $key . "=" . urlencode(json_encode($val)) . "&";
            } elseif ($val !== '' && $val !== null) {
                $signStr .= $key . "=" . urlencode($val) . "&";
            }
        }
        return hash("sha256", rtrim($signStr));
    }

    /**
     * RSA加密
     * @param array $data
     * @return string
     * @throws Exception
     */
    private function rsaEncrypt($data = [])
    {
        $encrypted = '';
        $key = $this->getPublicKey();
        $dataStr = is_array($data) ? json_encode($data, JSON_UNESCAPED_UNICODE) : $data;
        foreach (str_split($dataStr, 117) as $chunk) {
            openssl_public_encrypt($chunk, $encryptStr, $key);
            $encrypted .= $encryptStr;
        }
        return base64_encode($encrypted);
    }

    /**
     * RSA解密
     * @param $str
     * @param $config
     * @param $length
     * @return mixed
     */
    public function rsaDecrypt($str = '', $config, $length)
    {
        $decrypted = '';
        $key = $this->getPublicKey($config);

        foreach (str_split(base64_decode($str), $length) as $chunk) {
            openssl_public_decrypt($chunk, $decryptStr, $key);
            $decrypted .= $decryptStr;
        }

        return json_decode($decrypted, true);
    }


    /**
     * @function 公钥解密
     * @param $data
     * @return string|null
     */
    public function pubDecrypt($crypted, $config)
    {
        if (!is_string($crypted)) {
            return null;
        }
        $key = $this->getPublicKey($config);
        $data = str_split(base64_decode($crypted), 256);


        $r = openssl_public_decrypt($this->strToHex($data[0]), $decrypted, $key);
        if ($r) {
            return $decrypted;
        }
        return null;

    }

    /**
     *字符串转十六进制函数
     * @pream string $str='abc';
     */

    public function strToHex($str)
    {

        $hex = "";

        for ($i = 0; $i < strlen($str); $i++) $hex .= dechex(ord($str[$i]));

        $hex = strtoupper($hex);

        return $hex;

    }


    /**
     * 私钥解密（金小宝）
     * @param $content
     * @param $publicKey
     * @return string
     */

    public function decryptJin($content)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->jin_config['private_key'], 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";

        $content = base64_decode($content);
        $decrypt = '';
        foreach (str_split($content, 256) as $item) {
            $temp = '';
            openssl_private_decrypt($item, $temp, $privateKey);
            $decrypt .= $temp;
        }
        return $decrypt;
    }

    /**
     * RSA公钥解密
     * @param $content
     * @param $publicKey
     * @return string
     */

    public function rsa_decode($public_key, $encryptData)
    {
        $pem = chunk_split($public_key, 64, "\n");//转换为pem格式的公钥
        $pem = "-----BEGIN PUBLIC KEY-----\n" . $pem . "-----END PUBLIC KEY-----\n";
        $publicKey = openssl_pkey_get_public($pem);

        if (!$publicKey) return true;

        //解密以后的数据
        $decryptData = '';
        $encryptData = strtr($encryptData, '-_', '+/');
        $encryptData = base64_decode($encryptData);

        ///////////////////////////////用公钥解密////////////////////////
        if (openssl_public_decrypt($encryptData, $decryptData, $publicKey, OPENSSL_PKCS1_PADDING)) {
            return $decryptData;
        } else {
            return false;
        }
    }

    private $shaKey = "w6xrgeg47ye9yjl4azlp0ut5lq7j7hd4";

    /**
     * dec CBC
     * @param $encrypted
     * @param $key
     * @return false|string
     */
    public function des_cbc_decrypt($encrypted, $key)
    {
        $encrypted = strtr($encrypted, '-_', '+/');
        $encrypted = base64_decode($encrypted);
        $key       = str_pad($key, 24, '0');
        $td        = @mcrypt_module_open(MCRYPT_3DES, '', MCRYPT_MODE_CBC, '');
        if ($this->iv == '') {
            $iv = @mcrypt_create_iv(mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
        } else {
            $iv = $this->iv;
        }
        $ks = @mcrypt_enc_get_key_size($td);
        @mcrypt_generic_init($td, $key, $iv);
        $decrypted = @mdecrypt_generic($td, $encrypted);
        @mcrypt_generic_deinit($td);
        @mcrypt_module_close($td);
        $y = $this->pkcs5_unpad($decrypted);
        return $y;
    }

    /**
     * sha1验证
     * @return bool
     */
    public function rsa_verify($data)
    {
        $sign = sha1($data['one'] . $data['two'] . $this->shaKey);
        if ($sign == $data['three']) {
            return true;
        }
        return false;
    }

//    /**
//     * @param $encrypted
//     * @param $key
//     * @return string
//     */
//    public function des_cbc_decrypt($encrypted, $key)
//    {
//
//        $encrypted = base64_decode($encrypted);
//        $v = pack('H*', "1234567890abcdef");
//        $key = str_pad($key, 8, '0'); //3DES加密将8改为24
//        $sign = @openssl_decrypt($encrypted, 'DES-CBC', $key, OPENSSL_RAW_DATA | OPENSSL_NO_PADDING, $v);
//        $sign = $this->unPkcsPadding($sign);
//        $sign = rtrim($sign);
//        return $sign;
//
//    }

    /**
     * 去填充
     *
     * @param $str
     * @return string
     */
    private function unPkcsPadding($str)
    {
        @$pad = ord($str[strlen($str) - 1]);
        if ($pad > strlen($str)) {
            return false;
        }
        return substr($str, 0, -1 * $pad);
    }


    /**
     * RSA（私钥加密）
     * @param $str
     * @param $config
     * @param $length
     * @return mixed
     */
    public function rsaPrivateEncrypt($str = '', $lacara_config_saas)
    {

        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($this->lacara_config_saas['private_key'], 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";
        $pkey = openssl_pkey_get_private($privateKey);//$privateKey为私钥字符串
        openssl_private_encrypt($str, $encryptedData, $pkey);
        $encryptedData = base64_encode($encryptedData);
        return $encryptedData;
    }


    /**
     * 获取RSA公钥
     * @return false|resource
     * @throws Exception
     */
    private function getPublicKey($config)
    {

        $public_key = "-----BEGIN PUBLIC KEY-----\n" .
            wordwrap($this->$config['public_key'], 64, "\n", true) .
            "\n-----END PUBLIC KEY-----";


        $pub_key = openssl_pkey_get_public($public_key);
        if (!$pub_key) throw new Exception("无效公钥！");
        return $pub_key;
    }

    /**
     * 3DES 加密
     * @param $param
     * @return string
     */
    private function des3Encrypt($param)
    {
        return @base64_encode(openssl_encrypt($param, 'DES-EDE3', $this->_config['3des_key'], OPENSSL_RAW_DATA));
    }


    /**
     * 3DES 加密
     * @param $param
     * @param $key
     * @return string
     */
    public function des3EncryptDynamicKey($param, $key)
    {
        return @base64_encode(openssl_encrypt($param, 'DES-EDE3', $key, OPENSSL_RAW_DATA));
    }

    /**
     * 3DES 解密
     * @param $param
     * @return string
     */
    public function des3Decrypt($param)
    {
        return @openssl_decrypt(base64_decode($param), 'DES-EDE3', $this->_config_Yiyuan['3des_key'], OPENSSL_RAW_DATA);
    }


    /**
     * 3DES 解密
     * @param $param
     * @return string
     */
    public function des3DecryptOpen($param, $key)
    {
        return @openssl_decrypt(base64_decode($param), 'DES-EDE3', $key, OPENSSL_RAW_DATA);
    }


    /**
     * 加密方法，对数据进行加密，返回加密后的数据
     *
     * @param string $data 要加密的数据
     *
     * @return string
     *
     */
    public function encrypt_aes($data)
    {
        return openssl_encrypt($data, $this->method(), $this->getSk(), OPENSSL_RAW_DATA);
    }

    /**
     * 解密方法，对数据进行解密，返回解密后的数据
     *
     * @param string $data 要解密的数据
     *
     * @return string
     *
     */
    public function decrypt_aes($data)
    {
        return openssl_decrypt($data, $this->method(), $this->getSk(), OPENSSL_RAW_DATA);
    }

//加密方式 128位
    private function method()
    {
        return 'AES-128-ECB';
    }

    private $secretKey = 'cnzx6d4qAvg13GsQ';

//密钥 16位长度，超出部分不参与加密
    private function getSk()
    {
        return $this->secretKey;
    }


    /**
     * PHP7 AES 解密
     * @param string $str 需要解密的字符串
     * @param string $key 密钥
     * @param string $type 解密类型，支持base64_decode、hex2bin等
     * @return bool|string
     */
    public function ssl_decrypt($str, $key, $type = 'base64_decode')
    {
        $decrypt = call_user_func($type, $str);

        return openssl_decrypt($decrypt, 'aes-128-ecb', $key, OPENSSL_RAW_DATA);
    }

    /**
     * AES解密
     * @param $cipherText
     * @param $key
     * @return string
     * @throws \Exception
     */
    public function AESDecrypt($cipherText, $key)
    {
        $result = openssl_decrypt(base64_decode($cipherText), 'AES-128-ECB', $key, 1);
        if (!$result) {
            throw new \Exception('报文解密错误', 2003);
        }
        return $result;
    }

    /**
     * AES加密
     * @param $plainText
     * @param $key
     * @return string
     * @throws \Exception
     */
    public function AESEncrypt($plainText, $key)
    {
        try {
            $result = openssl_encrypt($plainText, 'AES-128-ECB', $key, 1);

            if (!$result) {
                throw new \Exception('报文加密错误');
            }

            return base64_encode($result);
        } catch (\Exception $e) {
            errorHandle::log($e);
            throw $e;
        }
    }


        // //处理响应结果
        // public function setResponse($response)
        // {
        //     $responseSecurityKey = Openssl::rsaDecrypt(
        //         $response['head']['securityKey'],
        //         $this->config->myPrivateKey
        //     );
        //     if(!$responseSecurityKey){
        //         throw new \Exception('Response securityKey error');
        //     }
    
        //     $responseSecurityOffSet = Openssl::rsaDecrypt(
        //         $response['head']['securityOffSet'],
        //         $this->config->myPrivateKey
        //     );
        //     if(!$responseSecurityOffSet){
        //         throw new \Exception('Response securityOffSet error');
        //     }
    
        //     $body = Openssl::aesDecryp(
        //         $response['body'],
        //         $this->config->cipherAlgo,
        //         $responseSecurityKey,
        //         $responseSecurityOffSet
        //     );
    
        //     if(!$body){
        //         throw new \Exception('Response body error');
        //     }
    
        //     return json_decode($body, true);
        // }


}
