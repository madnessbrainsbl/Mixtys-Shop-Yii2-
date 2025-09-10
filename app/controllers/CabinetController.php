<?php
namespace app\controllers;

use app\models\OrdersItems;
use app\models\Products;
use app\models\Review;
use yii;
use yii\db\Query;
use yii\bolt\models\Setting;

use yii\web\Controller;

use app\models\Auth;
use app\models\Categories;
use app\models\Cart;
use app\models\Cards;
use app\models\Certificates;
use app\models\CardsOperations;
use app\models\LoginForm;
use app\models\Orders;
use app\models\User;
use app\models\Users;

use yii\helpers\Url;
use yii\bolt\helpers\Image;
use yii\web\UploadedFile;

class CabinetController extends Controller
{		
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
			'oauth' => [
				'class' => 'yii\authclient\AuthAction',
				'successCallback' => [$this, 'onAuthSuccess'],
			],
		];
	}

    public function actionHistory()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/signin');
        }

        $user = \Yii::$app->user->identity;

        // Fetch paid orders with product details
        $orders = Orders::find()
            ->where(['user_id' => $user['admin_id']])
            ->andWhere(['is not', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        // Fetch unpaid orders with product details
        $ordersOther = Orders::find()
            ->where(['user_id' => $user['admin_id']])
            ->andWhere(['is', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        // Fetch order items with product details for paid orders
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItems[$order->id] = OrdersItems::find()
                ->joinWith('product') // Join with the products table
                ->where(['order_id' => $order->id])
                ->with('product')
                ->all();
        }

        $best = Products::find()->where(['is_new'=>0])->orderBy('rand()')->limit(8)->all();

        // Fetch order items with product details for unpaid orders
        $orderItemsOther = [];
        foreach ($ordersOther as $order) {
            $orderItemsOther[$order->id] = OrdersItems::find()
                ->joinWith('product') // Join with the products table
                ->where(['order_id' => $order->id])
                ->all();
        }

        return $this->render('history', [
            'user' => $user,
            'orders' => $orders,
            'orders2' => $ordersOther,
            'orderItems' => $orderItems,
            'orderItemsOther' => $orderItemsOther,
            'best' => $best,
        ]);
    }


    public function actionReturn()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/signin');
        }
        $products = Products::find()->select(['name', 'id'])->indexBy('id')->column();



        $user = Yii::$app->user->identity;

        $orders = Orders::find()
            ->where(['user_id' => $user->admin_id])
            ->andWhere(['is not', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        $ordersOther = Orders::find()
            ->where(['user_id' => $user->admin_id])
            ->andWhere(['is', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        $orderItems = [];
        $product = null; // Default qiymat

        foreach ($orders as $order) {
            $orderItems[$order->id] = OrdersItems::find()
                ->joinWith('product')
                ->where(['order_id' => $order->id])
                ->with('product')
                ->all();

            // Agar birinchi mahsulot bo'lsa, uni $product ga o'zlashtiramiz
            if (!$product && !empty($orderItems[$order->id])) {
                $product = $orderItems[$order->id][0]->product;
            }
        }

        $best = Products::find()->where(['is_new' => 0])->orderBy('rand()')->limit(8)->all();

        $orderItemsOther = [];
        foreach ($ordersOther as $order) {
            $orderItemsOther[$order->id] = OrdersItems::find()
                ->joinWith('product')
                ->where(['order_id' => $order->id])
                ->all();
        }

        return $this->render('return', [
            'user' => $user,
            'orders' => $orders,
            'orders2' => $ordersOther,
            'orderItems' => $orderItems,
            'orderItemsOther' => $orderItemsOther,
            'best' => $best,
            'product' => $product, // Mahsulotni view-ga yuboramiz
        ]);
    }

    public function actionReviews()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/signin');
        }

        $user = Yii::$app->user->identity;

        $reviews = Review::find()
            ->where(['user_id' => $user->admin_id])
            ->orderBy('id')
            ->all();

        return $this->render('reviews', [
            'user' => $user,
            'reviews' => $reviews,
        ]);
    }


    public function actionReturnedProducts()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/signin');
        }
        $products = Products::find()->select(['name', 'id'])->indexBy('id')->column();



        $user = Yii::$app->user->identity;

        $orders = Orders::find()
            ->where(['user_id' => $user->admin_id])
            ->andWhere(['is not', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        $ordersOther = Orders::find()
            ->where(['user_id' => $user->admin_id])
            ->andWhere(['is', 'payed_at', null])
            ->orderBy('id desc')
            ->all();

        $orderItems = [];
        $product = null; // Default qiymat

        foreach ($orders as $order) {
            $orderItems[$order->id] = OrdersItems::find()
                ->joinWith('product')
                ->where(['order_id' => $order->id])
                ->with('product')
                ->all();

            // Agar birinchi mahsulot bo'lsa, uni $product ga o'zlashtiramiz
            if (!$product && !empty($orderItems[$order->id])) {
                $product = $orderItems[$order->id][0]->product;
            }
        }

        $best = Products::find()->where(['is_new' => 0])->orderBy('rand()')->limit(8)->all();

        $orderItemsOther = [];
        foreach ($ordersOther as $order) {
            $orderItemsOther[$order->id] = OrdersItems::find()
                ->joinWith('product')
                ->where(['order_id' => $order->id])
                ->all();
        }

        return $this->render('returned-products', [
            'user' => $user,
            'orders' => $orders,
            'orders2' => $ordersOther,
            'orderItems' => $orderItems,
            'orderItemsOther' => $orderItemsOther,
            'best' => $best,
            'product' => $product, // Mahsulotni view-ga yuboramiz
        ]);
    }

    public function actionSignin()
	{	
		$model = new LoginForm;
		$error = false;
		$session = Yii::$app->session;
		$cookies = Yii::$app->response->cookies;
		$session_id = Yii::$app->getSession()->id;
						
		if (!Yii::$app->user->isGuest)
			$this->redirect(Yii::$app->user->getReturnUrl(['/profile']));
		
		// Вход по токену
		if (Yii::$app->request->get() && $key = Yii::$app->request->get('key')) {
			if ($user = User::findByAuthKey($key)) {
				Yii::$app->user->login($user);
								
				foreach(Cart::find()->where(['session_id'=>$session_id])->all() as $c) {
					$crt = new Cart();
					$crt->user_id = $user->admin_id;
					$crt->product_id = $c['product_id'];
					$crt->quantity = $c['quantity'];
					$crt->added_at = $c['added_at'];
					$crt->save();
					
					$c->delete();
				};
								
				if (($redirect = Yii::$app->request->cookies->get('redirect')) !== null) {
					$cookies->remove('redirect');
					return $this->redirect($redirect->value);
				}
				
				return $this->redirect(Yii::$app->user->getReturnUrl(['/profile']));
			}
		}
			
		if ($model->load(Yii::$app->request->post())) {
			if (!User::findByUsername(Yii::$app->request->post('LoginForm')['username'])) {
				$error = "login";
			} else {
				if ($model->login()) {										
					foreach(Cart::find()->where(['session_id'=>$session_id])->all() as $c) {
						$crt = new Cart();
						$crt->user_id = $model->user->admin_id;
						$crt->product_id = $c['product_id'];
						$crt->quantity = $c['quantity'];
						$crt->added_at = $c['added_at'];
						$crt->save();
						
						$c->delete();
					};
					
					return $this->redirect(Yii::$app->user->getReturnUrl(['/profile']));
				} else {
					$error = "password";
				}
			}
		}
			
		return $this->render('signin', [
			'model' => $model,
			'error' => $error
		]);
	}
	
	public function actionSignup()
	{		
		$model = new LoginForm;
		$error = false;
		$session = Yii::$app->session;
		$cookies = Yii::$app->response->cookies;
						
		if (!Yii::$app->user->isGuest)
			$this->redirect(Yii::$app->user->getReturnUrl(['/profile']));
					
		if ($model->load(Yii::$app->request->post())) {
			if (User::findByUsername(Yii::$app->request->post('LoginForm')['username'])) {
				$error = "login";
			} else {				
				$user = new User([
					'username' => (string)mb_strtolower(Yii::$app->request->post('LoginForm')['username']),
					'password' => Yii::$app->request->post('LoginForm')['password'],
					'name' => Yii::$app->request->post('LoginForm')['name'],
					'surname' => Yii::$app->request->post('LoginForm')['surname'],
					'phone' => Yii::$app->request->post('LoginForm')['phone'],
				]);
				
// 				$transaction = $user->getDb()->beginTransaction();
				
				if ($user->save()) {
					$params = [
						'login' => $user->username,
						'password' => Yii::$app->request->post('LoginForm')['password'],
						'authkey' => $user->auth_key
					];
					
/*
					\Yii::$app->mailer->compose(['html' => 'signup'], $params)
			            ->setTo($user->username)
			            ->setFrom(['noreply@mixtys.ru' => 'mixtys'])
						->setSubject(Yii::t('common', 'Регистрация в интернет-магазине MIXTYS'))
			            ->send();
*/
			            
			        $model->login();
			        
			        if (isset($session_id)) {						
						foreach(Cart::find()->where(['session_id'=>$session_id])->all() as $c) {
							$crt = new Cart();
							$crt->user_id = $model->user->admin_id;
							$crt->product_id = $c['product_id'];
							$crt->quantity = $c['quantity'];
							$crt->added_at = $c['added_at'];
							$crt->save();
							
							$c->delete();
						};
					}
			        
			        return $this->redirect('/signin?key='.$user->auth_key);
			        
			        return $this->redirect(Yii::$app->user->getReturnUrl(['/profile']));
				}
			}
		}
					
		return $this->render('signup', [
			'model' => $model,
			'error' => $error
		]);
	}
	
	public function actionForget()
	{		
		$error = false;
		$model = new User;
		
		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['/profile']);
		}
		
		if (Yii::$app->request->post()) {
			if (Yii::$app->request->post('email')) {
			    $user = User::findByUsername(Yii::$app->request->post('email'));
			    if ($user){
					$params = [
						'key' => $user->auth_key
					];
					
					\Yii::$app->mailer->compose(['html' => 'forget'], $params)
			            ->setTo($user->username)
			            ->setFrom(['noreply@mixtys.ru' => 'mixtys'])
						->setSubject(Yii::t('common', 'Восстановление пароля'))
			            ->send();
			        
			        return $this->redirect(['/password']);
				} else {
					$error = "login";
				}
			}
		}
		
		return $this->render('forget', [
			'model' => $model,
			'error' => $error
		]);
	}
	
	public function actionPassword() {		
		$error = false;
		$model = new User;
		
		$mode = "key";
		if (Yii::$app->request->get('key')) {	
			if (User::findByAuthKey(Yii::$app->request->get('key'))){
				$model = User::findByAuthKey(Yii::$app->request->get('key'));
				$mode = "password";
				
				if($model->load(Yii::$app->request->post())) {
					$model->save();
					
					Yii::$app->user->login($model);
					Yii::$app->session->setFlash('password', "Пароль успешно изменен");
					
					return $this->redirect(['/profile']);
				}
			} else {
				$error = 'key';
			}
		}
		
		return $this->render($mode, [
			'model' => $model,
			'error' => $error
		]);
	}

	public function actionReward()
	{
		if (Yii::$app->user->isGuest) {
			return $this->redirect('/signin');
		}

		$user = \Yii::$app->user->identity;
		$isGuest = Yii::$app->user->isGuest;

		$orders = Orders::find()->where(['user_id'=>$user['admin_id']])->andWhere(['>', 'bonus_plus_sum', 0])->orderBy('created_at desc')->all();

		$curl = curl_init();

		$header = array();
		$header[] = 'Content-Type: application/json';
		$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');

		curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/customer?phone='.$user['phone']);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
		// curl_setopt($curl, CURLOPT_POST, true);
		// curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		$result = curl_exec($curl);

		$bonus = json_decode($result, true);

		if(!$result){die("Connection Failure");}
		curl_close($curl);

		return $this->render('reward', [
			'user' => $user,
			'bonus' => $bonus,
			'orders' => $orders
		]);
	}

    public function actionProfile()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect('/signin');
        }

        $user = \Yii::$app->user->identity;

        if (\Yii::$app->request->post()) {
            if ($_POST['action'] == "profile") {
                $user->name = \Yii::$app->request->post('User')['name'];
                $user->username = \Yii::$app->request->post('User')['username'];
                $user->phone = \Yii::$app->request->post('User')['phone'];

                // Check if email is unique
                $email = \Yii::$app->request->post('User')['username'];
                if (!User::findOne(['username' => $email]) || $email == $user->username) {
                    $user->username = $email;
                } else {
                    Yii::$app->session->setFlash('error', 'This email is already taken.');
                    return $this->refresh();
                }

                if ($user->save()) {
                    Yii::$app->session->setFlash('success', 'Profile updated successfully.');
                    return $this->refresh();
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to update profile.');
                }
            }

            if ($_POST['action'] == "password") {
                if (\Yii::$app->request->post('passwd') == \Yii::$app->request->post('passwd2')){
                    $user->password = \Yii::$app->request->post('passwd');
                    if ($user->save()) {
                        Yii::$app->session->setFlash('success', 'Password updated successfully.');
                    } else {
                        Yii::$app->session->setFlash('error', 'Failed to update password.');
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Passwords do not match.');
                }

                return $this->redirect(['/profile']);
            }
        }

        $orders = Orders::find()->where(['user_id' => $user['admin_id']])->andWhere(['is not', 'payed_at', null])->orderBy('id desc')->all();
        $ordersOther = Orders::find()->where(['user_id' => $user['admin_id']])->andWhere(['is', 'payed_at', null])->orderBy('id desc')->all();

        foreach (Categories::find()->all() as $category) {
            $categories[$category['id']] = $category;
        }

        $template = 'profile';

        return $this->render($template, [
            'user' => $user,
            'orders' => $orders,
            'orders2' => $ordersOther,
        ]);
    }

	public function actionLogout()
	{
		Yii::$app->user->logout();

		return $this->redirect(Yii::$app->homeUrl);
	}
}