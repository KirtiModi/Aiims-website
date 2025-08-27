<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_controller extends CI_controller {
	public function __construct(){  
		parent::__construct(); 
		$this->load->helper("url");
		$this->load->library(array("form_validation","session"));
		$this->load->model(array('User_model'));
	} 

	public function index() {
		$rows['title'] = array('name' => 'login');
		$this->load->view('backend/login');
	} 

	public function login_submit() {
		$this->form_validation->set_rules('email_id', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			$data['error'] = validation_errors();
			$this->load->view('backend/login', $data);
		} else {
			$email = $this->input->post('email_id');
			$password = $this->input->post('password');

			// Here you would typically check the credentials against the database
			if ($email == '') {
				$data['error'] = 'Email is required';
				$this->load->view('backend/login', $data);
			} elseif ($password == '') {
				$data['error'] = 'Password is required';
				$this->load->view('backend/login', $data);
			} else {
				$username = $this->input->post('email_id');
				$password = md5($this->input->post('password'));
				$check_login = $this->User_model->get_admin($username,$password);

				if($check_login<>'')
				{
					if($check_login[0]['status']==1){
						if($check_login[0]['usertype']==1){
							$data = array(
								'admin_logged_in'  =>  TRUE,
								'admin_username' => $check_login[0]['username'],
								'admin_usertype' => $check_login[0]['usertype'],
								'admin_userid' => $check_login[0]['id']
							);
							$this->session->set_userdata($data);
							redirect(base_url('admin-dashboard'));
						}
						else{
							$data = array(
								'u_logged_in'  =>  TRUE,
								'u_username' => $check_login[0]['username'],
								'u_usertype' => $check_login[0]['usertype'],
								'u_userid' => $check_login[0]['id']
							);
							$this->session->set_userdata($data);
							redirect(base_url('usertype-dashboard'));
						}

					}
					else{
						$this->session->set_flashdata('login_error', 'Sorry, your account is blocked.', 300);
						redirect(base_url().'admin-login');
					}

				}
				else{
					$this->session->set_flashdata('login_error', 'Please check your username or password and try again.', 300);
					redirect(base_url().'admin-login');
				}
			}

			// If login fails, you can set an error message
		}
	}

	public function logout(){
	            $this->session->sess_destroy();
    			redirect(base_url('admin-login'));
	}
	

	public function dashboard() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'dashboard','title' => 'Admin dashboard');
			//$rows['rows_values'] = $this->User_model->selectdata_asc('tbl_shipping_type');
			$rows['recruitment_count'] = $this->db->get('recruitment')->num_rows();

			$rows['user_count'] = $this->db->where('status', 1)->where('usertype!=', '1')->get('tbl_admin')->num_rows();
			$rows['dept_count'] = $this->db->get('tbl_department')->num_rows();
			$this->load->view('backend/dashboard',$rows);
		}
		else if ($this->session->userdata('u_logged_in')) {
			$rows['menu_name'] = array('name' => 'dashboard');
			$this->load->view('backend/udashboard',$rows);
		}
		else {
			redirect('admin-login');
		}
	}

	public function recurtitement1() {
		if ($this->session->userdata('admin_logged_in')) {
		$rows['menu_name'] = array('name' => 'recurtitement1','title' => 'Recruitment');
		$this->load->view('backend/recurtitement1', $rows);
		}else {
			redirect('admin-login');
		}
	}

	public function save_recurtitement_form() {
			$data = [
				'title_eng' => $this->input->post('pageTitle'),
				'content_eng' => $this->input->post('pageContentBrg'),
				'title_hindi' => $this->input->post('pageTitle2'),
				'content_hindi' => $this->input->post('pageContentSmall'),
				'publish_date' => $this->input->post('activeDate'),
				'status' => $this->input->post('publishStatus'),
				'approved_by' => $this->input->post('approvedBy'),
				'resolved' => $this->input->post('resolved'),
				'my_comment' => $this->input->post('myComment'),
				'meta_keywords' => $this->input->post('metaKeywords'),
				'meta_description' => $this->input->post('metaDescription'),
				// Add more fields as needed
			];

			// Handle file upload if needed
			if (!empty($_FILES['fileUpload']['name'])) {
				$config['upload_path'] = './upload/';
				$config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
				$this->load->library('upload', $config);
				if ($this->upload->do_upload('fileUpload')) {
					$upload_data = $this->upload->data();
					$data['file_url'] = $upload_data['file_name'];
				} else {
					$data['file_url'] = '';
				}
			}

			// Save to DB (example, adjust table/fields as needed)
			$this->db->insert('recruitment', $data);

			// Redirect or show success
			redirect('recurtitement1'); // or load a view
    }
	// In application/controllers/backend/Recruitment.php
	public function recruitment_list()
	{
		$data['menu_name'] = array('name' => 'recruitment_list','title' => 'Recruitment List');
		$data['recruitments'] = $this->db->get('recruitment')->result_array();
		$this->load->view('backend/recruitment_list', $data);
	}

	public function recruitment_edit($id) {
	
		$data['menu_name'] = array('name' => 'recruitment_list','title' => 'Recruitment Edit');
		$data['recruitment'] = $this->db->get_where('recruitment', ['id' => $id])->row_array();
		if (!$data['recruitment']) {
			show_404();
		}
		$this->load->view('backend/edit_recurtitement', $data);
	}

	public function recruitment_update() {
		$id = $this->input->post('id');
		// Build data array first
		$data = array(
			'title_eng' => $this->input->post('title_eng'),
			'content_eng' => $this->input->post('content_eng'),
			'title_hindi' => $this->input->post('title_hindi'),
			'content_hindi' => $this->input->post('content_hindi'),
			'publish_date' => $this->input->post('publish_date'),
			'status' => $this->input->post('status'),
			'approved_by' => $this->input->post('approved_by'),
			'resolved' => $this->input->post('resolved'),
			'my_comment' => $this->input->post('my_comment'),
			'meta_keywords' => $this->input->post('meta_keywords'),
			'meta_description' => $this->input->post('meta_description'),
		);

		// Handle file upload if needed
		if (!empty($_FILES['fileUpload']['name'])) {
			$config['upload_path'] = './upload/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
			$this->load->library('upload', $config);
			if ($this->upload->do_upload('fileUpload')) {
				$upload_data = $this->upload->data();
				$data['file_url'] = $upload_data['file_name']; // Store just the file name
			} else {
				if(!empty($this->input->post('file_url'))) {
					$data['file_url'] = $this->input->post('file_url');
				} else {
					$data['file_url'] = '';
				}
			}
		} else if (!empty($this->input->post('file_url'))) {
			// If no new file uploaded, keep the old file_url
			$data['file_url'] = $this->input->post('file_url');
		}

		$this->db->where('id', $id);
		$this->db->update('recruitment', $data);
		//print_r($this->db->last_query()); exit();
		$this->session->set_flashdata('success', 'Recruitment updated successfully.');
		// Redirect to the recruitment list page
		redirect('recruitment_list');
	}

	public function recruitment_delete($id) {
		$this->db->delete('recruitment', ['id' => $id]);
		redirect('recruitment_list');
	}

	public function myprofile() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'myprofile','title' => 'My Profile');
			$rows['profile'] = $this->User_model->get_profile($this->session->userdata('admin_userid'));
			
			$this->load->view('backend/profile', $rows);
		} 
		else if ($this->session->userdata('u_logged_in')) {
			$rows['menu_name'] = array('name' => 'myprofile','name' => 'My ProfileV');
			$this->load->view('backend/umypage', $rows);
		} 
		else {
			redirect('admin-login');
		}
	}

	public function update_profile() {
		if ($this->session->userdata('admin_logged_in')) {
			$user_id = $this->session->userdata('admin_userid');
			$data = array(
				'username' => $this->input->post('username'),
				'email_id' => $this->input->post('email_id'),
				'usernumber' => $this->input->post('usernumber'),
				'dob' => $this->input->post('dob'),
				'gender' => $this->input->post('gender'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'pincode' => $this->input->post('pincode'),
				'maritalStatus' => $this->input->post('maritalStatus'),
				'aboutYou' => $this->input->post('aboutYou')
			);
			$this->db->where('id', $user_id);
			$this->db->update('tbl_admin', $data);
			$this->session->set_flashdata('success', 'Profile updated successfully.');
			redirect('myprofile');
		} else {
			redirect('admin-login');
		}
	}

	public function change_password() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'change_password','title' => 'Edit Password');
			$rows['profile'] = $this->User_model->get_profile($this->session->userdata('admin_userid'));
			$this->load->view('backend/change_password', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function update_password() {
		if ($this->session->userdata('admin_logged_in')) {
			$user_id = $this->session->userdata('admin_userid');
			$current_password = md5($this->input->post('current_password'));
			$new_password = md5($this->input->post('new_password'));
			$confirm_password = md5($this->input->post('confirm_password'));

			$profile = $this->User_model->get_profile($user_id);
			if ($profile['password'] == $current_password) {
				if ($new_password == $confirm_password) {
					$this->db->where('id', $user_id);
					$this->db->update('tbl_admin', array('password' => $new_password,'org_pass' => $this->input->post('new_password')));
					$this->session->set_flashdata('success', 'Password updated successfully.');
				} else {
					$this->session->set_flashdata('error', 'New password and confirm password do not match.');
				}
			} else {
				$this->session->set_flashdata('error', 'Current password is incorrect.');
			}
			redirect('change_password');
		} else {
			redirect('admin-login');
		}
	}

	public function education() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'education','title' => 'Educational Details');
			$rows['profile'] = $this->User_model->get_profile($this->session->userdata('admin_userid'));
			$rows['education'] = $this->User_model->get_education($this->session->userdata('admin_userid'));
			$rows['departments'] = $this->User_model->get_departments();
			$rows['designation'] = $this->User_model->get_designation();
			$this->load->view('backend/education', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function update_education() {
		if ($this->session->userdata('admin_logged_in')) {
			$user_id = $this->session->userdata('admin_userid');
			if (!$this->User_model->get_education($user_id)) {
				// Insert new education record if it doesn't exist
				$data = array(
					'user_id' => $user_id,
					'department_id' => $this->input->post('department'),
					'designation_id' => $this->input->post('designation'),
					'area_of_expertise' => $this->input->post('expertise'),
					'publications' => $this->input->post('publication'),
					'books_chapters_published' => $this->input->post('books'),
					'Miscellaneous' => $this->input->post('miscellaneous'),
					'membership_training' => $this->input->post('membership'),
					'qualification' => $this->input->post('qualification'),
					'university' => $this->input->post('university'),
					'passing_year' => $this->input->post('year'),
					'marks' => $this->input->post('marks')
				);
				$this->db->insert('tbl_education', $data);
				$this->session->set_flashdata('success', 'Educational details added successfully.');
			}
			else{
				// Update existing education record
				$data = array(
					'department_id' => $this->input->post('department'),
					'designation_id' => $this->input->post('designation'),
					'area_of_expertise' => $this->input->post('expertise'),
					'publications' => $this->input->post('publication'),
					'books_chapters_published' => $this->input->post('books'),
					'Miscellaneous' => $this->input->post('miscellaneous'),
					'membership_training' => $this->input->post('membership'),
					'qualification' => $this->input->post('qualification'),
					'university' => $this->input->post('university'),
					'passing_year' => $this->input->post('year'),
					'marks' => $this->input->post('marks')
				);
				$this->db->where('user_id', $user_id);
				$this->db->update('tbl_education', $data);
				$this->session->set_flashdata('success', 'Educational details updated successfully.');
			}
			
			redirect('education');
		} else {
			redirect('admin-login');
		}
	}

	public function department_list() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'department_list','title' => 'Department List');
			$rows['departments'] = $this->User_model->get_departments();
			$this->load->view('backend/department_list', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function department_add_view() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'department_list','title' => 'Department List');
			$rows['departments'] = $this->User_model->get_departments();
			$this->load->view('backend/department', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function add_department() {
		if ($this->session->userdata('admin_logged_in')) {
			$dept_name = $this->input->post('dept_name');
			if (!empty($dept_name)) {
				$data = array('dept_name' => $dept_name);
				$this->db->insert('tbl_department', $data);
				$this->session->set_flashdata('success', 'Department added successfully.');
			} else {
				$this->session->set_flashdata('error', 'Department name cannot be empty.');
			}
			redirect('department');
		} else {
			redirect('admin-login');
		}
	}

	public function department_edit($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'department_list','title' => 'Edit Department');
			$rows['department'] = $this->User_model->get_department_by_id($id);
			if (!$rows['department']) {
				show_404();
			}
			$this->load->view('backend/edit_department', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function update_department() {
		if ($this->session->userdata('admin_logged_in')) {
			$id = $this->input->post('dept_id');
			$dept_name = $this->input->post('dept_name');
			if (!empty($dept_name)) {
				$data = array('dept_name' => $dept_name);
				$this->db->where('id', $id);
				$this->db->update('tbl_department', $data);
				$this->session->set_flashdata('success', 'Department updated successfully.');
			} else {
				$this->session->set_flashdata('error', 'Department name cannot be empty.');
			}
			redirect('department');
		} else {
			redirect('admin-login');
		}
	}

	public function department_delete($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$this->db->delete('tbl_department', array('id' => $id));
			$this->session->set_flashdata('success', 'Department deleted successfully.');
			redirect('department');
		} else {
			redirect('admin-login');
		}
	}

	//designation functions
	public function designation_list() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'designation_list','title' => 'Designation List');
			$rows['designation'] = $this->User_model->get_designation();
			$this->load->view('backend/designation_list', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function designation() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'designation','title' => 'Designation');
			$rows['designation'] = $this->User_model->get_designation();
			$this->load->view('backend/designation', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function add_designation() {
		if ($this->session->userdata('admin_logged_in')) {
			$designation_name = $this->input->post('designation_name');
			if (!empty($designation_name)) {
				$data = array('designation_name' => $designation_name);
				$this->db->insert('tbl_designation', $data);
				$this->session->set_flashdata('success', 'Designation added successfully.');
			} else {
				$this->session->set_flashdata('error', 'Designation name cannot be empty.');
			}
			redirect('designation');
		} else {
			redirect('admin-login');
		}
	}

	public function designation_add_view() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'designation_list','title' => 'Add Designation');
			$rows['designation'] = $this->User_model->get_designation();
			$this->load->view('backend/designation', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function designation_edit($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'designation_list','title' => 'Edit Designation');
			$rows['designation'] = $this->User_model->get_designation();
			$rows['edit_designation'] = $this->db->get_where('tbl_designation', array('id' => $id))->row_array();
			if (!$rows['edit_designation']) {
				show_404();
			}
			$this->load->view('backend/edit_designation', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function update_designation() {
		if ($this->session->userdata('admin_logged_in')) {
			$id = $this->input->post('design_id');
			$designation_name = $this->input->post('designation_name');
			if (!empty($designation_name)) {
				$data = array('designation_name' => $designation_name);
				$this->db->where('id', $id);
				$this->db->update('tbl_designation', $data);
				$this->session->set_flashdata('success', 'Designation updated successfully.');
			} else {
				$this->session->set_flashdata('error', 'Designation name cannot be empty.');
			}
			redirect('designation');
		} else {
			redirect('admin-login');
		}
	}

	public function designation_delete($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$this->db->delete('tbl_designation', array('id' => $id));
			$this->session->set_flashdata('success', 'Designation deleted successfully.');
			redirect('designation');
		} else {
			redirect('admin-login');
		}
	}


	// News and Updates functions
	public function news_and_updates() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'news_and_updates','title' => 'News and Updates');
			$rows['news_and_updates'] = $this->User_model->get_news_and_updates();
			$this->load->view('backend/news_and_updates', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function add_news_and_updates() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'news_and_updates','title' => 'Add News and Updates');
			$this->load->view('backend/add_news_and_updates', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function save_news_and_updates() {
		if ($this->session->userdata('admin_logged_in')) {

			$data = array(
				'title' => $this->input->post('title'),
				'description' => $this->input->post('description'),
				'created_by' => $this->session->userdata('admin_username'),
				'start_date' => $this->input->post('start_date'),
				'end_date' => $this->input->post('end_date')
			);
			// Load upload library only once (best placed in constructor or before this block)
			$this->load->library('upload');

			if (!empty($_FILES['news_image']['name'])) {
				$config['upload_path'] = './upload/';
				$config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
				$config['max_size'] = 2048; // Optional: 2MB size limit
				$config['encrypt_name'] = TRUE; // Optional: avoid filename conflicts

				$this->upload->initialize($config); // Important if you're loading config dynamically

				if ($this->upload->do_upload('news_image')) {
					$upload_data = $this->upload->data();
					$data['news_image'] = $upload_data['file_name'];
				} else {
					// Optional: handle error message
					$data['news_image'] = '';
					$data['upload_error'] = $this->upload->display_errors();
				}
			} else {
				$data['news_image'] = '';
			}
			// Insert the data into the database
			$data['publish_date'] = date('Y-m-d H:i:s'); // Set created date to current time
			$this->db->insert('tbl_news_and_updates', $data);
			$this->session->set_flashdata('success', 'News and Updates added successfully.');
			redirect('news_and_updates');
		} else {
			redirect('admin-login');
		}
	}

	public function edit_news_and_updates($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'news_and_updates','title' => 'Edit News and Updates');
			$rows['news'] = $this->db->get_where('tbl_news_and_updates', array('id' => $id))->row_array();
			if (!$rows['news']) {
				show_404();
			}
			$this->load->view('backend/edit_news_and_updates', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function update_news_and_updates() {
		if ($this->session->userdata('admin_logged_in')) {
			$id = $this->input->post('news_id');
			$data = array(
				'title' => $this->input->post('title'),
				'description' => $this->input->post('description'),
				'created_by' => $this->session->userdata('admin_username'),
				'start_date' => $this->input->post('start_date'),
				'end_date' => $this->input->post('end_date')
			);
			// Load upload library only once (best placed in constructor or before this block)
			$this->load->library('upload');

			if (!empty($_FILES['news_image']['name'])) {
				$config['upload_path'] = './upload/';
				$config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
				$config['max_size'] = 2048; // Optional: 2MB size limit
				$config['encrypt_name'] = TRUE; // Optional: avoid filename conflicts

				$this->upload->initialize($config); // Important if you're loading config dynamically

				if ($this->upload->do_upload('news_image')) {
					$upload_data = $this->upload->data();
					$data['news_image'] = $upload_data['file_name'];
				} else {
					// Optional: handle error message
					$data['news_image'] = '';
					$data['upload_error'] = $this->upload->display_errors();
				}
			} else {
				$data['news_image'] = '';
			}
			// Insert the data into the database
			$data['publish_date'] = date('Y-m-d H:i:s'); // Set created date to current time
			$this->db->where('id', $id);
			$this->db->update('tbl_news_and_updates', $data);
			$this->session->set_flashdata('success', 'News and Updates updated successfully.');
			redirect('news_and_updates');
		} else {
			redirect('admin-login');
		}
	}

	public function delete_news_and_updates($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$this->db->delete('tbl_news_and_updates', array('id' => $id));
			$this->session->set_flashdata('success', 'News and Updates deleted successfully.');
			redirect('news_and_updates');
		} else {
			redirect('admin-login');
		}
	}

	// Tender functions
	public function tender_list() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'tender_list','title' => 'Tender List');
			$rows['tenders'] = $this->db->get('tbl_tender')->result_array();
			$this->load->view('backend/tender_list', $rows);
		} else {
			redirect('admin-login');
		}
	}
	public function tender_add_view() {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'tender_list','title' => 'Add Tender');
			$this->load->view('backend/add_tender', $rows);
		} else {
			redirect('admin-login');
		}
	}

	public function add_tender() {
		if ($this->session->userdata('admin_logged_in')) {
			$data = array(
				'tender_title' => $this->input->post('tender_title'),
				'tender_description' => $this->input->post('tender_description'),
				'publish_date' => $this->input->post('publish_date'),
				'due_date' => $this->input->post('due_date'),
				'status' => $this->input->post('status')
			);
			$this->db->insert('tbl_tender', $data);
			$this->session->set_flashdata('success', 'Tender added successfully.');
			redirect('tender_list');
		} else {
			redirect('admin-login');
		}
	}

	public function edit_tender($id) {
		if ($this->session->userdata('admin_logged_in')) {
			$rows['menu_name'] = array('name' => 'tender_list','title' => 'Edit Tender');
			$rows['tender'] = $this->db->get_where('tbl_tender', array('id' => $id))->row_array();
			if (!$rows['tender']) {
				show_404();
			}
			$this->load->view('backend/edit_tender', $rows);
		} else {
			redirect('admin-login');
		}
	}
	public function update_tender() {
		if ($this->session->userdata('admin_logged_in')) {
			$id = $this->input->post('tender_id');
			$data = array(
				'tender_title' => $this->input->post('tender_title'),
				'tender_description' => $this->input->post('tender_description'),
				'publish_date' => $this->input->post('publish_date'),
				'due_date' => $this->input->post('due_date'),
				'status' => $this->input->post('status')
			);
			$this->db->where('id', $id);
			$this->db->update('tbl_tender', $data);
			$this->session->set_flashdata('success', 'Tender updated successfully.');
			redirect('tender_list');
		} else {
			redirect('admin-login');
		}

	}

}
?>
