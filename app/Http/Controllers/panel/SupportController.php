<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\FileManager;
use App\Models\Contact;
use App\Models\Social;
use App\Models\Support;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SupportController extends Controller
{
    public function index()
    {
        $supporters = Support::paginate(10);
        return view('panel/support/index', compact('supporters'));
    }

    public function create()
    {
        return view('panel.support.add');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        Support::add($request);
        cache()->forget('fix_supporters');
        return redirect('panel/support')->with('success', 'پشتیبان اضافه شد');
    }

    public function edit($id)
    {
        $support = Support::find($id);
        return view('panel.support.edit', compact('support'));
    }

    public function update($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required'
        ]);
        if($validator->fails())
            throw new ValidationException($validator);
        $support = Support::find($id);
        if(! $support)
            return back()->with('danger' , 'خطایی رخ داد');
        $support->update([
            'name' => $request->name,
            'mobile' => $request->mobile
        ]);
        cache()->forget('fix_supporters');
        return redirect('panel/support')->with('success', 'تغییرات انجام شد');
    }

    public function inactive($id)
    {
        $support = Support::find($id);
        $support->active = 0;
        $support->save();
        cache()->forget('fix_supporters');
        return redirect('panel/support')->with('success', 'تغییرات انجام شد');
    }
    public function active($id)
    {
        $support = Support::find($id);
        $support->active = 1;
        $support->save();
        cache()->forget('fix_supporters');
        return redirect('panel/support')->with('success', 'تغییرات انجام شد');
    }

    public function contact(Request $request)
    {
        $site = array_key_exists($request->site, Contact::SITES) ? $request->site : 'moboplus';
        $contact = Contact::forSite($site);
        return view('panel.support.contact', compact('contact', 'site'));
    }

    public function SaveContact(Request $request)
    {
        $request->validate(['site' => 'required|in:'.implode(',', array_keys(Contact::SITES))]);
        $tel = null;
        if($request->has('tel') and $request->tel != '')
            $tel = json_encode(explode(',', $request->tel));
        $contact = Contact::forSite($request->site);
        if( ! $contact){
            $contact = new Contact();
            $contact->site = $request->site;
        }
        $contact->address = $request->address;
        $contact->tel = $tel;
        $contact->email = $request->email;
        $contact->up_time = $request->up_time;
        $contact->save();
        cache()->forget('contact');
        cache()->forget('result_contact');
        return back()->with('success', 'تغییرات انجام شد');

    }

    public function SocialNetworks()
    {
        $socials = Social::paginate(10);
        return view('panel.support.social', compact('socials'));
    }

    public function AddSocialNetwork(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'link' => 'required',
            'icon' => 'image|mimes:jpeg,png,jpg,svg'
        ]);
        if($validator->fails())
            throw new ValidationException();
        $icon = FileManager::upload($request->file('icon'));
        Social::create([
            'name' => $request->name,
            'link' => $request->link,
            'icon' => $icon
        ]);
        return back()->with('success', 'انجام شد');
    }

    public function RemoveSocialNetwork($id)
    {
        $social = Social::find($id);
        if(! $social)
            return back()->with('danger', 'خطایی رخ داد');
        $social->delete();
        return back()->with('success', 'حذف شد');
    }
}
